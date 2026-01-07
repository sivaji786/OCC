<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\AssetModel;
use App\Models\AssetLifecycleEventModel;
use App\Models\DepreciationScheduleModel;
use App\Models\DepreciationEntryModel;
use App\Models\AssetMaintenanceScheduleModel;
use App\Models\AssetPerformanceRecordModel;
use App\Services\DepreciationService;
use App\Services\NotificationService;

class AssetControl extends ResourceController
{
    // Assets CRUD
    public function index()
    {
        $model = new AssetModel();
        return $this->respond($model->findAll());
    }

    public function create()
    {
        $model = new AssetModel();
        $data = $this->request->getJSON(true);
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    public function show($id = null)
    {
        $model = new AssetModel();
        $asset = $model->find($id);
        if (!$asset) return $this->failNotFound('Asset not found');

        // Fetch related data
        $eventModel = new AssetLifecycleEventModel();
        $depModel = new DepreciationScheduleModel();
        $maintModel = new AssetMaintenanceScheduleModel();
        
        $asset['lifecycle_events'] = $eventModel->where('asset_id', $id)->findAll();
        $asset['depreciation_schedule'] = $depModel->where('asset_id', $id)->first();
        $asset['maintenance_schedules'] = $maintModel->where('asset_id', $id)->findAll();

        return $this->respond($asset);
    }

    public function update($id = null)
    {
        $model = new AssetModel();
        $data = $this->request->getJSON(true);
        if ($model->update($id, $data)) {
            return $this->respond($data);
        }
        return $this->fail($model->errors());
    }

    // Lifecycle Events
    public function addLifecycleEvent($assetId)
    {
        $model = new AssetLifecycleEventModel();
        $data = $this->request->getJSON(true);
        $data['asset_id'] = $assetId;
        if ($model->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    // Depreciation
    public function createDepreciationSchedule($assetId)
    {
        $model = new DepreciationScheduleModel();
        $data = $this->request->getJSON(true);
        $data['asset_id'] = $assetId;
        
        if ($model->insert($data)) {
            $scheduleId = $model->getInsertID();
            
            // Auto-generate initial depreciation entries using DepreciationService
            $depService = new DepreciationService();
            $currentPeriod = date('Y-m');
            $entries = $depService->generateDepreciationEntries($scheduleId, $currentPeriod, $currentPeriod);
            
            return $this->respondCreated([
                'schedule' => $data,
                'schedule_id' => $scheduleId,
                'initial_entries_generated' => count($entries)
            ]);
        }
        return $this->fail($model->errors());
    }

    public function getDepreciationEntries($assetId)
    {
        $depModel = new DepreciationScheduleModel();
        $schedule = $depModel->where('asset_id', $assetId)->first();
        
        if (!$schedule) return $this->respond([]);

        $entryModel = new DepreciationEntryModel();
        $entries = $entryModel->where('schedule_id', $schedule['id'])->findAll();
        return $this->respond($entries);
    }

    // Maintenance
    public function addMaintenanceSchedule($assetId)
    {
        $model = new AssetMaintenanceScheduleModel();
        $data = $this->request->getJSON(true);
        $data['asset_id'] = $assetId;
        
        if ($model->insert($data)) {
            // Notify asset owner about scheduled maintenance
            $asset = $this->assetModel->find($assetId);
            if ($asset && isset($asset['owning_department_id'])) {
                $notificationService = new NotificationService();
                $notificationService->notifyMaintenanceDue(
                    $asset['owning_department_id'],
                    $assetId,
                    $model->getInsertID()
                );
            }
            
            return $this->respondCreated($data);
        }
        return $this->fail($model->errors());
    }

    /**
     * Run batch depreciation for all active assets
     */
    public function runBatchDepreciation()
    {
        $data = $this->request->getJSON(true);
        $asOfDate = $data['as_of_date'] ?? date('Y-m-d');
        
        $depService = new DepreciationService();
        $results = $depService->runBatchDepreciation($asOfDate);
        
        return $this->respond($results);
    }

    /**
     * Preview depreciation impact
     */
    public function previewDepreciation()
    {
        $data = $this->request->getJSON(true);
        $asOfDate = $data['as_of_date'] ?? date('Y-m-d');
        
        // Similar to batch run but without saving
        $period = date('Y-m', strtotime($asOfDate));
        
        $assets = $this->assetModel
            ->where('current_status', 'InService')
            ->findAll();
        
        $preview = [
            'period' => $period,
            'total_assets' => count($assets),
            'total_depreciation' => 0,
            'assets' => []
        ];
        
        $depService = new DepreciationService();
        $scheduleModel = new DepreciationScheduleModel();
        
        foreach ($assets as $asset) {
            $schedule = $scheduleModel->where('asset_id', $asset['id'])->first();
            
            if ($schedule) {
                // Calculate what would be depreciated
                $depSchedule = $depService->generateSchedule(
                    $asset,
                    $schedule['method'],
                    $asset['useful_life_years'],
                    $asset['salvage_value'],
                    $schedule['start_date']
                );
                
                // Find entry for current period
                foreach ($depSchedule as $entry) {
                    $entryPeriod = date('Y-m', strtotime($entry['period_start']));
                    if ($entryPeriod === $period) {
                        $preview['assets'][] = [
                            'asset_id' => $asset['id'],
                            'asset_name' => $asset['name'],
                            'depreciation_amount' => $entry['depreciation_amount']
                        ];
                        $preview['total_depreciation'] += $entry['depreciation_amount'];
                        break;
                    }
                }
            }
        }
        
        return $this->respond($preview);
    }

    /**
     * Generate depreciation entries for a specific asset
     */
    public function generateDepreciationEntries($assetId)
    {
        $data = $this->request->getJSON(true);
        $startPeriod = $data['start_period'] ?? date('Y-m');
        $endPeriod = $data['end_period'] ?? $startPeriod;
        
        $scheduleModel = new DepreciationScheduleModel();
        $schedule = $scheduleModel->where('asset_id', $assetId)->first();
        
        if (!$schedule) {
            return $this->failNotFound('No depreciation schedule found for this asset');
        }
        
        $depService = new DepreciationService();
        $entries = $depService->generateDepreciationEntries($schedule['id'], $startPeriod, $endPeriod);
        
        return $this->respond([
            'entries_generated' => count($entries),
            'entries' => $entries
        ]);
    }
}
