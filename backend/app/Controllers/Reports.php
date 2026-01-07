<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ProjectModel;
use App\Models\DepartmentModel;
use App\Models\JournalModel;
use App\Models\BudgetModel;
use App\Models\InvestmentPerformanceRecordModel;
use App\Models\ResourceModel;
use App\Models\CapitalPoolModel;

class Reports extends ResourceController
{
    protected $format = 'json';

    /**
     * Get Project Profitability (Revenue vs Cost)
     */
    public function getProjectProfitability()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $db = \Config\Database::connect();
        
        $query = "
            SELECT 
                p.id, p.name, p.code, p.current_budget,
                COALESCE(revenue.total_revenue, 0) as revenue,
                COALESCE(cost.total_cost, 0) as cost,
                (COALESCE(revenue.total_revenue, 0) - COALESCE(cost.total_cost, 0)) as profit,
                CASE 
                    WHEN COALESCE(revenue.total_revenue, 0) > 0 
                    THEN ((COALESCE(revenue.total_revenue, 0) - COALESCE(cost.total_cost, 0)) / COALESCE(revenue.total_revenue, 1) * 100) 
                    ELSE 0 
                END as margin_percentage
            FROM projects p
            LEFT JOIN (
                SELECT project_id, SUM(amount) as total_revenue
                FROM invoices
                WHERE status = 'Paid'
                " . ($startDate ? "AND created_at >= '$startDate'" : "") . "
                " . ($endDate ? "AND created_at <= '$endDate'" : "") . "
                GROUP BY project_id
            ) revenue ON revenue.project_id = p.id
            LEFT JOIN (
                SELECT project_id, SUM(amount) as total_cost
                FROM expenses
                WHERE status = 'Approved'
                " . ($startDate ? "AND expense_date >= '$startDate'" : "") . "
                " . ($endDate ? "AND expense_date <= '$endDate'" : "") . "
                GROUP BY project_id
            ) cost ON cost.project_id = p.id
            ORDER BY revenue DESC
        ";
        
        $results = $db->query($query)->getResultArray();
        
        return $this->respond([
            'data' => $results,
            'summary' => [
                'total_revenue' => array_sum(array_column($results, 'revenue')),
                'total_cost' => array_sum(array_column($results, 'cost')),
                'total_profit' => array_sum(array_column($results, 'profit')),
                'average_margin' => count($results) > 0 ? array_sum(array_column($results, 'margin_percentage')) / count($results) : 0,
            ]
        ]);
    }
    
    /**
     * Get Department Spend (Cost Center Rollup)
     */
    public function getDepartmentSpend()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        $fiscalYear = $this->request->getGet('fiscal_year');
        
        $db = \Config\Database::connect();
        
        $query = "
            SELECT 
                d.id, d.name as department_name,
                COUNT(DISTINCT e.id) as expense_count,
                COALESCE(SUM(e.amount), 0) as total_spend
            FROM departments d
            LEFT JOIN cost_centers cc ON cc.department_id = d.id
            LEFT JOIN expenses e ON e.cost_center_id = cc.id AND e.status = 'Approved'
            " . ($startDate ? "AND e.expense_date >= '$startDate'" : "") . "
            " . ($endDate ? "AND e.expense_date <= '$endDate'" : "") . "
            GROUP BY d.id
            ORDER BY total_spend DESC
        ";
        
        $results = $db->query($query)->getResultArray();
        
        // Add budget comparison if fiscal year provided
        if ($fiscalYear) {
            foreach ($results as &$row) {
                $budgetQuery = "
                    SELECT SUM(amount) as budgeted_amount
                    FROM budgets
                    WHERE fiscal_year = '$fiscalYear'
                    AND department_id = {$row['id']}
                ";
                $budget = $db->query($budgetQuery)->getRowArray();
                
                $row['budgeted_amount'] = $budget ? (float)$budget['budgeted_amount'] : 0;
                $row['variance'] = $row['budgeted_amount'] - (float)$row['total_spend'];
                $row['variance_percentage'] = $row['budgeted_amount'] > 0 
                    ? (($row['variance'] / $row['budgeted_amount']) * 100) 
                    : 0;
            }
        }
        
        return $this->respond([
            'data' => $results,
            'summary' => [
                'total_spend' => array_sum(array_column($results, 'total_spend')),
                'total_budget' => isset($results[0]['budgeted_amount']) ? array_sum(array_column($results, 'budgeted_amount')) : 0,
            ]
        ]);
    }

    /**
     * Budget Variance Report
     */
    public function budgetVariance()
    {
        $fiscalYear = $this->request->getGet('fiscal_year') ?? date('Y');
        $period = $this->request->getGet('period');
        
        $db = \Config\Database::connect();
        
        $query = "
            SELECT 
                b.account_id, a.account_code, a.account_name, b.period,
                SUM(b.amount) as budgeted_amount,
                COALESCE(actuals.actual_amount, 0) as actual_amount,
                (SUM(b.amount) - COALESCE(actuals.actual_amount, 0)) as variance,
                CASE 
                    WHEN SUM(b.amount) > 0 
                    THEN ((SUM(b.amount) - COALESCE(actuals.actual_amount, 0)) / SUM(b.amount) * 100)
                    ELSE 0
                END as variance_percentage
            FROM budgets b
            JOIN accounts a ON a.id = b.account_id
            LEFT JOIN (
                SELECT account_id, period, SUM(amount) as actual_amount
                FROM journals
                WHERE YEAR(transaction_date) = '$fiscalYear'
                " . ($period ? "AND period = '$period'" : "") . "
                GROUP BY account_id, period
            ) actuals ON actuals.account_id = b.account_id AND actuals.period = b.period
            WHERE b.fiscal_year = '$fiscalYear'
            " . ($period ? "AND b.period = '$period'" : "") . "
            GROUP BY b.account_id, b.period
            ORDER BY ABS(variance) DESC
        ";
        
        $results = $db->query($query)->getResultArray();
        
        foreach ($results as &$row) {
            $row['status'] = (float)$row['variance'] >= 0 ? 'under_budget' : 'over_budget';
        }
        
        return $this->respond([
            'data' => $results,
            'summary' => [
                'total_budgeted' => array_sum(array_column($results, 'budgeted_amount')),
                'total_actual' => array_sum(array_column($results, 'actual_amount')),
                'total_variance' => array_sum(array_column($results, 'variance')),
            ]
        ]);
    }

    /**
     * Cash Flow Report
     */
    public function cashFlow()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-01-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        
        $db = \Config\Database::connect();
        
        // Get cash movements by activity type
        $query = "
            SELECT 
                COALESCE(SUM(CASE WHEN a.account_type = 'Operating' AND j.transaction_type = 'credit' THEN j.amount ELSE 0 END), 0) -
                COALESCE(SUM(CASE WHEN a.account_type = 'Operating' AND j.transaction_type = 'debit' THEN j.amount ELSE 0 END), 0) as operating_activities,
                
                COALESCE(SUM(CASE WHEN a.account_type = 'Investing' AND j.transaction_type = 'credit' THEN j.amount ELSE 0 END), 0) -
                COALESCE(SUM(CASE WHEN a.account_type = 'Investing' AND j.transaction_type = 'debit' THEN j.amount ELSE 0 END), 0) as investing_activities,
                
                COALESCE(SUM(CASE WHEN a.account_type = 'Financing' AND j.transaction_type = 'credit' THEN j.amount ELSE 0 END), 0) -
                COALESCE(SUM(CASE WHEN a.account_type = 'Financing' AND j.transaction_type = 'debit' THEN j.amount ELSE 0 END), 0) as financing_activities
            FROM journals j
            JOIN accounts a ON a.id = j.account_id
            WHERE j.transaction_date >= '$startDate'
            AND j.transaction_date <= '$endDate'
        ";
        
        $result = $db->query($query)->getRowArray();
        
        $operating = (float)($result['operating_activities'] ?? 0);
        $investing = (float)($result['investing_activities'] ?? 0);
        $financing = (float)($result['financing_activities'] ?? 0);
        
        return $this->respond([
            'data' => [
                'operating_activities' => $operating,
                'investing_activities' => $investing,
                'financing_activities' => $financing,
                'net_change_in_cash' => $operating + $investing + $financing,
            ],
            'period' => [
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]
        ]);
    }

    /**
     * Investment Performance Report
     */
    public function investmentPerformance()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $performanceModel = new InvestmentPerformanceRecordModel();
        $builder = $performanceModel->builder();
        
        if ($startDate) {
            $builder->where('period_date >=', $startDate);
        }
        if ($endDate) {
            $builder->where('period_date <=', $endDate);
        }
        
        $records = $builder->orderBy('period_date', 'ASC')->get()->getResultArray();
        
        // Format for frontend
        $formattedData = array_map(function($record) {
            $date = new \DateTime($record['period_date']);
            $year = $date->format('Y');
            $month = (int)$date->format('m');
            $quarter = ceil($month / 3);
            
            return [
                'period' => "{$year}-Q{$quarter}",
                'invested' => (float)$record['invested_amount'],
                'return' => (float)$record['realized_return'],
                'roi' => (float)$record['roi_percentage'],
            ];
        }, $records);
        
        return $this->respond([
            'data' => $formattedData,
            'summary' => [
                'total_invested' => array_sum(array_column($formattedData, 'invested')),
                'total_return' => array_sum(array_column($formattedData, 'return')),
                'average_roi' => count($formattedData) > 0 ? array_sum(array_column($formattedData, 'roi')) / count($formattedData) : 0,
            ]
        ]);
    }

    /**
     * Resource Utilization Report
     */
    public function resourceUtilization()
    {
        $startDate = $this->request->getGet('start_date');
        $endDate = $this->request->getGet('end_date');
        
        $db = \Config\Database::connect();
        
        $query = "
            SELECT 
                r.id, r.name, r.role, r.hourly_rate,
                COALESCE(SUM(ra.hours_allocated), 0) as total_hours,
                COALESCE(SUM(ra.hours_allocated * r.hourly_rate), 0) as total_cost,
                COUNT(DISTINCT ra.project_id) as project_count
            FROM resources r
            LEFT JOIN resource_allocations ra ON ra.resource_id = r.id
            " . ($startDate ? "AND ra.start_date >= '$startDate'" : "") . "
            " . ($endDate ? "AND ra.end_date <= '$endDate'" : "") . "
            WHERE r.status = 'active'
            GROUP BY r.id
            ORDER BY total_hours DESC
        ";
        
        $results = $db->query($query)->getResultArray();
        
        return $this->respond([
            'data' => $results,
            'summary' => [
                'total_hours' => array_sum(array_column($results, 'total_hours')),
                'total_cost' => array_sum(array_column($results, 'total_cost')),
                'total_resources' => count($results),
            ]
        ]);
    }

    /**
     * Capital Allocation Report
     */
    public function capitalAllocation()
    {
        $db = \Config\Database::connect();
        
        $query = "
            SELECT 
                p.id, p.pool_name, p.total_capital,
                COALESCE(SUM(cr.requested_amount), 0) as allocated_amount,
                (p.total_capital - COALESCE(SUM(cr.requested_amount), 0)) as available_amount,
                CASE 
                    WHEN p.total_capital > 0 
                    THEN (COALESCE(SUM(cr.requested_amount), 0) / p.total_capital * 100)
                    ELSE 0
                END as allocation_percentage
            FROM capital_pools p
            LEFT JOIN capital_requests cr ON cr.pool_id = p.id AND cr.status IN ('Approved', 'ApprovalPending')
            GROUP BY p.id
            ORDER BY allocation_percentage DESC
        ";
        
        $results = $db->query($query)->getResultArray();
        
        return $this->respond([
            'data' => $results,
            'summary' => [
                'total_capital' => array_sum(array_column($results, 'total_capital')),
                'total_allocated' => array_sum(array_column($results, 'allocated_amount')),
                'total_available' => array_sum(array_column($results, 'available_amount')),
            ]
        ]);
    }

    /**
     * Financial Statements (Balance Sheet)
     */
    public function financialStatements()
    {
        $asOfDate = $this->request->getGet('as_of_date') ?? date('Y-m-d');
        
        $db = \Config\Database::connect();
        
        // Get balances by account type
        $query = "
            SELECT 
                a.account_type,
                a.account_code,
                a.account_name,
                COALESCE(SUM(CASE WHEN j.transaction_type = 'debit' THEN j.amount ELSE -j.amount END), 0) as balance
            FROM accounts a
            LEFT JOIN journals j ON j.account_id = a.id AND j.transaction_date <= '$asOfDate'
            GROUP BY a.id
            ORDER BY a.account_code
        ";
        
        $results = $db->query($query)->getResultArray();
        
        // Group by account type
        $grouped = [];
        foreach ($results as $row) {
            $type = $row['account_type'];
            if (!isset($grouped[$type])) {
                $grouped[$type] = [];
            }
            $grouped[$type][] = $row;
        }
        
        return $this->respond([
            'data' => $grouped,
            'as_of_date' => $asOfDate,
        ]);
    }

    /**
     * Export report data
     */
    public function export()
    {
        $reportType = $this->request->getGet('report_type');
        $format = $this->request->getGet('format') ?? 'excel'; // excel, csv, pdf
        
        if (empty($reportType)) {
            return $this->failValidationErrors('Report type is required');
        }

        // Get report data based on type
        $data = [];
        $title = '';
        
        switch ($reportType) {
            case 'project-profitability':
                $result = $this->getProjectProfitability();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Project Profitability Report';
                break;
            case 'department-spend':
                $result = $this->getDepartmentSpend();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Department Spend Report';
                break;
            case 'budget-variance':
                $result = $this->budgetVariance();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Budget Variance Report';
                break;
            case 'cash-flow':
                $result = $this->cashFlow();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Cash Flow Report';
                break;
            case 'investment-performance':
                $result = $this->investmentPerformance();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Investment Performance Report';
                break;
            case 'resource-utilization':
                $result = $this->resourceUtilization();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Resource Utilization Report';
                break;
            case 'capital-allocation':
                $result = $this->capitalAllocation();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Capital Allocation Report';
                break;
            case 'financial-statements':
                $result = $this->financialStatements();
                $data = json_decode($result->getBody(), true)['data'] ?? [];
                $title = 'Financial Statements';
                break;
            default:
                return $this->failNotFound('Invalid report type');
        }

        if (empty($data)) {
            return $this->failNotFound('No data available for export');
        }

        $exportService = new \App\Libraries\ExportService();
        $filename = $reportType . '_' . date('Y-m-d_His');

        try {
            switch ($format) {
                case 'excel':
                    $filepath = $exportService->exportToExcel($data, $filename);
                    break;
                case 'csv':
                    $filepath = $exportService->exportToCsv($data, $filename);
                    break;
                case 'pdf':
                    $filepath = $exportService->exportToPdf($data, $filename, $title);
                    break;
                default:
                    return $this->failValidationErrors('Invalid export format');
            }

            // Return file for download
            return $this->response->download($filepath, null)->setFileName(basename($filepath));
        } catch (\Exception $e) {
            log_message('error', 'Export failed: ' . $e->getMessage());
            return $this->failServerError('Export failed: ' . $e->getMessage());
        }
    }
}
