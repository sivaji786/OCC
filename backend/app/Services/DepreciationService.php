<?php

namespace App\Services;

use App\Models\AssetModel;
use App\Models\DepreciationScheduleModel;
use App\Models\DepreciationEntryModel;

class DepreciationService
{
    protected $assetModel;
    protected $scheduleModel;
    protected $entryModel;
    protected $journalService;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
        $this->scheduleModel = new DepreciationScheduleModel();
        $this->entryModel = new DepreciationEntryModel();
        $this->journalService = new \App\Services\JournalAutomationService();
    }

    /**
     * Calculate straight-line depreciation
     */
    public function calculateStraightLine($cost, $salvage, $lifeYears)
    {
        if ($lifeYears <= 0) return 0;
        return ($cost - $salvage) / $lifeYears;
    }

    /**
     * Calculate declining balance depreciation
     * 
     * @param float $cost Asset cost
     * @param float $salvage Salvage value
     * @param float $rate Depreciation rate (e.g., 2.0 for double declining balance)
     * @param int $year Current year
     * @param float $accumulatedDepreciation Accumulated depreciation so far
     * @return float Depreciation amount for the year
     */
    public function calculateDecliningBalance($cost, $salvage, $rate, $year, $accumulatedDepreciation = 0)
    {
        $bookValue = $cost - $accumulatedDepreciation;
        
        // Don't depreciate below salvage value
        if ($bookValue <= $salvage) {
            return 0;
        }

        $depreciation = $bookValue * $rate;
        
        // Ensure we don't go below salvage value
        if ($bookValue - $depreciation < $salvage) {
            $depreciation = $bookValue - $salvage;
        }

        return $depreciation;
    }

    /**
     * Generate depreciation schedule
     */
    public function generateSchedule($asset, $method, $lifeYears, $salvage, $startDate)
    {
        $entries = [];
        $cost = $asset['acquisition_cost'];
        $currentBookValue = $cost;
        $accumulatedDepreciation = 0;
        $date = new \DateTime($startDate);

        $annualDepreciation = 0;
        if ($method === 'StraightLine') {
            $annualDepreciation = $this->calculateStraightLine($cost, $salvage, $lifeYears);
        }

        for ($i = 1; $i <= $lifeYears; $i++) {
            $periodStart = $date->format('Y-m-d');
            $date->modify('+1 year');
            $periodEnd = $date->format('Y-m-d');

            if ($method === 'StraightLine') {
                $amount = $annualDepreciation;
            } elseif ($method === 'DecliningBalance') {
                $rate = 2.0 / $lifeYears; // Double declining balance
                $amount = $this->calculateDecliningBalance($cost, $salvage, $rate, $i, $accumulatedDepreciation);
            } else {
                $amount = 0;
            }

            $accumulatedDepreciation += $amount;
            $currentBookValue -= $amount;

            $entries[] = [
                'period_start' => $periodStart,
                'period_end' => $periodEnd,
                'depreciation_amount' => $amount,
                'accumulated_depreciation' => $accumulatedDepreciation,
                'book_value' => max($salvage, $currentBookValue)
            ];
        }

        return $entries;
    }

    /**
     * Generate depreciation entries for a specific schedule and period range
     * 
     * @param int $scheduleId
     * @param string $startPeriod YYYY-MM format
     * @param string $endPeriod YYYY-MM format
     * @return array Generated entries
     */
    public function generateDepreciationEntries($scheduleId, $startPeriod, $endPeriod)
    {
        $schedule = $this->scheduleModel->find($scheduleId);
        
        if (!$schedule) {
            return ['error' => 'Schedule not found'];
        }

        $asset = $this->assetModel->find($schedule['asset_id']);
        
        if (!$asset) {
            return ['error' => 'Asset not found'];
        }

        // Generate entries based on schedule method
        $entries = $this->generateSchedule(
            $asset,
            $schedule['method'],
            $asset['useful_life_years'],
            $asset['salvage_value'],
            $schedule['start_date']
        );

        $generatedEntries = [];
        $currentPeriod = new \DateTime($startPeriod . '-01');
        $endPeriodDate = new \DateTime($endPeriod . '-01');

        foreach ($entries as $entry) {
            $entryDate = new \DateTime($entry['period_start']);
            
            // Check if entry falls within the requested period range
            if ($entryDate >= $currentPeriod && $entryDate <= $endPeriodDate) {
                // Check if entry already exists
                $existing = $this->entryModel
                    ->where('asset_id', $asset['id'])
                    ->where('period', $entryDate->format('Y-m'))
                    ->first();

                if (!$existing) {
                    $entryData = [
                        'asset_id' => $asset['id'],
                        'period' => $entryDate->format('Y-m'),
                        'depreciation_amount' => $entry['depreciation_amount'],
                        'accumulated_depreciation' => $entry['accumulated_depreciation'],
                        'net_book_value' => $entry['book_value']
                    ];

                    $entryId = $this->entryModel->insert($entryData);

                    // Create GL journal entry
                    $journal = $this->journalService->createJournalFromDepreciation(
                        $asset['id'],
                        $entryDate->format('Y-m'),
                        $entry['depreciation_amount']
                    );

                    if ($journal) {
                        // Link journal to depreciation entry
                        $this->entryModel->update($entryId, [
                            'linked_journal_id' => $journal['journal_id']
                        ]);
                    }

                    $generatedEntries[] = array_merge($entryData, ['id' => $entryId]);
                }
            }
        }

        return $generatedEntries;
    }

    /**
     * Run batch depreciation for all active assets as of a specific date
     * 
     * @param string $asOfDate Date in Y-m-d format
     * @return array Results summary
     */
    public function runBatchDepreciation($asOfDate)
    {
        $period = date('Y-m', strtotime($asOfDate));
        
        // Get all assets with active depreciation schedules
        $assets = $this->assetModel
            ->where('current_status', 'InService')
            ->findAll();

        $results = [
            'total_assets' => count($assets),
            'processed' => 0,
            'skipped' => 0,
            'errors' => 0,
            'total_depreciation' => 0,
            'details' => []
        ];

        foreach ($assets as $asset) {
            // Get active depreciation schedule
            $schedule = $this->scheduleModel
                ->where('asset_id', $asset['id'])
                ->first();

            if (!$schedule) {
                $results['skipped']++;
                $results['details'][] = [
                    'asset_id' => $asset['id'],
                    'asset_name' => $asset['name'],
                    'status' => 'skipped',
                    'reason' => 'No depreciation schedule'
                ];
                continue;
            }

            // Check if already processed for this period
            $existing = $this->entryModel
                ->where('asset_id', $asset['id'])
                ->where('period', $period)
                ->first();

            if ($existing) {
                $results['skipped']++;
                $results['details'][] = [
                    'asset_id' => $asset['id'],
                    'asset_name' => $asset['name'],
                    'status' => 'skipped',
                    'reason' => 'Already processed for this period'
                ];
                continue;
            }

            try {
                // Generate depreciation entry
                $entries = $this->generateDepreciationEntries($schedule['id'], $period, $period);

                if (!empty($entries)) {
                    $results['processed']++;
                    $results['total_depreciation'] += $entries[0]['depreciation_amount'];
                    $results['details'][] = [
                        'asset_id' => $asset['id'],
                        'asset_name' => $asset['name'],
                        'status' => 'success',
                        'depreciation_amount' => $entries[0]['depreciation_amount']
                    ];
                } else {
                    $results['skipped']++;
                    $results['details'][] = [
                        'asset_id' => $asset['id'],
                        'asset_name' => $asset['name'],
                        'status' => 'skipped',
                        'reason' => 'No entries generated'
                    ];
                }
            } catch (\Exception $e) {
                $results['errors']++;
                $results['details'][] = [
                    'asset_id' => $asset['id'],
                    'asset_name' => $asset['name'],
                    'status' => 'error',
                    'error' => $e->getMessage()
                ];
            }
        }

        return $results;
    }

    /**
     * Reverse a depreciation entry
     * 
     * @param int $entryId
     * @return bool
     */
    public function reverseDepreciationEntry($entryId)
    {
        $entry = $this->entryModel->find($entryId);

        if (!$entry) {
            return false;
        }

        // Reverse the GL journal if it exists
        if ($entry['linked_journal_id']) {
            $this->journalService->reverseJournal(
                $entry['linked_journal_id'],
                'Depreciation entry reversal'
            );
        }

        // Delete the depreciation entry
        return $this->entryModel->delete($entryId);
    }
}
