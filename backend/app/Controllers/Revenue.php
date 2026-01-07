<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\ContractModel;
use App\Models\InvoiceModel;
use App\Services\JournalAutomationService;
use App\Services\NotificationService;
use App\Services\RevenueRecognitionService;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Label\Font\NotoSans;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\PngWriter;

class Revenue extends ResourceController
{
    protected $contractModel;
    protected $invoiceModel;
    protected $journalService;
    protected $notificationService;
    protected $recognitionService;

    public function __construct()
    {
        $this->contractModel = new ContractModel();
        $this->invoiceModel = new InvoiceModel();
        $this->journalService = new JournalAutomationService();
        $this->notificationService = new NotificationService();
        $this->recognitionService = new RevenueRecognitionService();
    }

    // --- Contracts ---

    public function getContracts()
    {
        $data = $this->contractModel->findAll();
        return $this->respond($data);
    }

    public function getContract($id = null)
    {
        $data = $this->contractModel->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Contract not found');
    }

    public function createContract()
    {
        $data = $this->request->getJSON(true);
        if ($this->contractModel->insert($data)) {
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($this->contractModel->errors());
    }

    // --- Invoices ---

    public function getInvoices()
    {
        $data = $this->invoiceModel->findAll();
        return $this->respond($data);
    }

    public function getInvoice($id = null)
    {
        $data = $this->invoiceModel->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('Invoice not found');
    }

    public function downloadInvoice($id = null)
    {
        $invoice = $this->invoiceModel->find($id);
        if (!$invoice) {
            return $this->failNotFound('Invoice not found');
        }

        // Fetch Contract and Customer (Mock for now)
        $contract = $this->contractModel->find($invoice['contract_id']);
        $customer = ['name' => 'Acme Corp', 'address' => '123 Business Rd, Tech City, TC 90210', 'tax_id' => 'TAX-889922'];

        // Generate Giro Code (Simple ISO 11649 mod 97-10 style approximation)
        $giroCode = $this->generateGiroCode($invoice['invoice_number'], $invoice['amount']);

        // Generate EPC-QR Code if Unpaid
        $qrImage = '';
        if ($invoice['status'] !== 'Paid' && $invoice['status'] !== 'Cancelled') {
             // Basic EPC069-12 format (Simplified for Demo)
             // Service Tag: BCD
             // Version: 002
             // Encoding: 1 (UTF-8)
             // Transfer: SCT
             // BIC: 
             // Name: One Click Cloud Solutions
             // IBAN: US9912345678900000 (Mock)
             // Amount: EUR 100.00
             // Purpose: 
             // Remittance: RF18...
             $epcData = "BCD\n002\n1\nSCT\n\nOne Click Cloud Solutions\nUS9912345678900000\nEUR" . number_format($invoice['amount'], 2, '.', '') . "\n\n" . $giroCode . "\n";
             
             $builder = new Builder(
                writer: new PngWriter(),
                writerOptions: [],
                validateResult: false,
                data: $epcData,
                encoding: new Encoding('UTF-8'),
                errorCorrectionLevel: ErrorCorrectionLevel::High,
                size: 150,
                margin: 10,
                roundBlockSizeMode: RoundBlockSizeMode::Margin
             );
             $result = $builder->build();
             
             $qrImage = '<img src="' . $result->getDataUri() . '" alt="Giro QR Code" style="width: 100px; height: 100px;">';
        }

        // HTML Template
        $html = '
        <!DOCTYPE html>
        <html>
        <head>
            <style>
                body { font-family: sans-serif; color: #333; }
                .header { text-align: center; margin-bottom: 40px; }
                .header h1 { margin: 0; color: #2c3e50; }
                .meta { width: 100%; margin-bottom: 30px; }
                .meta td { vertical-align: top; padding: 5px; }
                .invoice-box { border: 1px solid #ddd; padding: 20px; }
                .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .table th, .table td { border: 1px solid #ddd; padding: 10px; text-align: left; }
                .table th { background-color: #f8f9fa; }
                .total { text-align: right; font-weight: bold; font-size: 1.2em; margin-top: 20px; }
                .footer { margin-top: 50px; font-size: 0.8em; color: #777; border-top: 1px solid #eee; padding-top: 20px; }
                .giro { background: #fdfdfd; padding: 10px; border: 1px dashed #ccc; margin-top: 30px; }
                .status-stamp { position: absolute; top: 150px; right: 50px; font-size: 3em; color: rgba(200,0,0,0.2); transform: rotate(-20deg); border: 5px solid rgba(200,0,0,0.2); padding: 10px; border-radius: 10px; text-transform: uppercase; }
                .status-stamp.paid { color: rgba(0,200,0,0.2); border-color: rgba(0,200,0,0.2); }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>INVOICE</h1>
                <p>One Click Cloud Solutions</p>
            </div>

            ' . ($invoice['status'] != 'Issued' ? '<div class="status-stamp ' . strtolower($invoice['status']) . '">' . $invoice['status'] . '</div>' : '') . '

            <table class="meta">
                <tr>
                    <td width="50%">
                        <strong>Bill To:</strong><br>
                        ' . $customer['name'] . '<br>
                        ' . $customer['address'] . '<br>
                        Tax ID: ' . $customer['tax_id'] . '
                    </td>
                    <td width="50%" style="text-align: right;">
                        <strong>Invoice #:</strong> ' . $invoice['invoice_number'] . '<br>
                        <strong>Issue Date:</strong> ' . $invoice['issue_date'] . '<br>
                        <strong>Due Date:</strong> ' . $invoice['due_date'] . '<br>
                        <strong>Contract Link:</strong> ' . ($contract['contract_number'] ?? 'N/A') . '
                    </td>
                </tr>
            </table>

            <table class="table">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th width="20%">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Professional Services - ' . ($contract['contract_type'] ?? 'General') . ' Contract</td>
                        <td>' . number_format($invoice['amount'], 2) . ' ' . $invoice['currency'] . '</td>
                    </tr>
                </tbody>
            </table>

            <div class="total">
                Total: ' . number_format($invoice['amount'], 2) . ' ' . $invoice['currency'] . '
            </div>

            <table width="100%" class="giro">
                <tr>
                    <td align="center" style="border: none;">
                         ' . $qrImage . '
                    </td>
                    <td align="left" style="border: none; vertical-align: middle;">
                        <strong>Payment Reference (Giro):</strong><br>
                        <span style="font-family: monospace; font-size: 1.5em; letter-spacing: 2px;">' . $giroCode . '</span><br>
                        <small>Scan to pay with your banking app</small>
                    </td>
                </tr>
            </table>

            <div class="footer">
                Thank you for your business. Please include the payment reference number with your transfer.<br>
                Bank: Global City Bank | IBAN: US99 1234 5678 9000 00
            </div>
        </body>
        </html>';

        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="Invoice_' . $invoice['invoice_number'] . '.pdf"')
            ->setBody($dompdf->output());
    }

    private function generateGiroCode($invoiceNum, $amount)
    {
        // Simple mock generation
        $num = preg_replace('/[^0-9]/', '', $invoiceNum);
        // Ensure some length
        $num = str_pad(substr($num, 0, 10), 10, '0', STR_PAD_LEFT);
        return 'RF18 ' . chunk_split($num . '1234', 4, ' ');
    }
    
    public function updateInvoiceStatus($id = null)
    {
        $input = $this->request->getJSON(true);
        $status = $input['status'] ?? null;
        
        if (!in_array($status, ['Draft', 'Issued', 'Paid', 'Cancelled', 'Overdue'])) {
             return $this->failValidationError('Invalid Status');
        }

        $invoice = $this->invoiceModel->find($id);
        $oldStatus = $invoice['status'];

        // Update status
        $this->invoiceModel->update($id, ['status' => $status]);

        // Auto-generate GL journal when invoice is issued
        if ($status === 'Issued' && $oldStatus !== 'Issued') {
            $journal = $this->journalService->createJournalFromInvoice($id);
            
            if ($journal) {
                // Link journal to invoice
                $this->invoiceModel->update($id, ['linked_journal_id' => $journal['journal_id']]);
            }
        }

        return $this->respond([
            'message' => 'Invoice status updated to ' . $status,
            'journal_created' => isset($journal) ? true : false
        ]);
    }

    public function createInvoice()
    {
        $data = $this->request->getJSON(true);
        
        if ($this->invoiceModel->insert($data)) {
            $invoiceId = $this->invoiceModel->getInsertID();
            
            // Auto-generate GL journal if status is 'Issued'
            if (isset($data['status']) && $data['status'] === 'Issued') {
                $journal = $this->journalService->createJournalFromInvoice($invoiceId);
                
                if ($journal) {
                    $this->invoiceModel->update($invoiceId, ['linked_journal_id' => $journal['journal_id']]);
                }
            }
            
            return $this->respondCreated(array_merge($data, ['id' => $invoiceId]));
        }
        return $this->failValidationErrors($this->invoiceModel->errors());
    }

    /**
     * Get contracts expiring within specified days
     */
    public function getExpiringContracts()
    {
        $days = $this->request->getGet('days') ?? 30;
        
        $expiringDate = date('Y-m-d', strtotime("+{$days} days"));
        $today = date('Y-m-d');
        
        $contracts = $this->contractModel
            ->where('end_date >=', $today)
            ->where('end_date <=', $expiringDate)
            ->where('status', 'Active')
            ->findAll();
        
        return $this->respond($contracts);
    }

    // --- Revenue Recognition ---

    public function recognizeRevenue($contractId)
    {
        $period = $this->request->getGet('period') ?? date('Y-m');
        $result = $this->recognitionService->recognizeRevenue($contractId, $period);
        
        return $this->respond($result);
    }

    public function runBatchRecognition()
    {
        $data = $this->request->getJSON(true);
        $period = $data['period'] ?? date('Y-m');
        
        $results = $this->recognitionService->runBatchRecognition($period);
        
        return $this->respond($results);
    }

    public function seedRevenueData()
    {
        $db = \Config\Database::connect();
        
        // 1. Seed Contracts
        if ($this->contractModel->countAllResults() === 0) {
            $contracts = [];
            for ($i = 1; $i <= 5; $i++) {
                $contracts[] = [
                    'contract_number' => 'CTR-2025-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'customer_id' => 1, // Mock customer
                    'project_id' => null,
                    'contract_type' => $i % 2 == 0 ? 'Fixed' : 'TimeMaterial',
                    'start_date' => date('Y-m-01', strtotime('-' . rand(1, 6) . ' months')),
                    'end_date' => date('Y-m-01', strtotime('+' . rand(6, 12) . ' months')),
                    'total_value' => rand(50000, 500000),
                    'currency' => 'USD',
                    'status' => 'Active',
                    'created_at' => date('Y-m-d H:i:s')
                ];
            }
            
            $builder = $db->table('contracts');
            foreach ($contracts as $c) {
                 $builder->insert($c);
            }
        }

        // 2. Seed Invoices
        if ($this->invoiceModel->countAllResults() === 0) {
            $invoices = [];
            $contractIds = $this->contractModel->findColumn('id');
            
            if ($contractIds) {
                for ($j = 1; $j <= 10; $j++) {
                    $issueDate = date('Y-m-d', strtotime('-' . rand(0, 90) . ' days'));
                    $invoices[] = [
                        'invoice_number' => 'INV-2025-' . str_pad($j, 4, '0', STR_PAD_LEFT),
                        'contract_id' => $contractIds[array_rand($contractIds)],
                        'customer_id' => 1,
                        'issue_date' => $issueDate,
                        'due_date' => date('Y-m-d', strtotime($issueDate . ' + 30 days')),
                        'amount' => rand(5000, 25000),
                        'currency' => 'USD',
                        'status' => rand(0, 1) ? 'Paid' : 'Issued',
                        'created_at' => date('Y-m-d H:i:s')
                    ];
                }
                
                $builder = $db->table('invoices');
                foreach ($invoices as $inv) {
                    $builder->insert($inv);
                }
            }
        }

        return $this->respondCreated(['message' => 'Revenue data seeded successfully']);
    }
}
