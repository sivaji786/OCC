<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class DuplicateChecker extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        $query = $db->query("SELECT title, COUNT(*) as count FROM investment_opportunities GROUP BY title HAVING count > 1");
        $results = $query->getResultArray();

        if (empty($results)) {
            echo "No duplicates found in investment_opportunities.\n";
        } else {
            echo "Duplicates found:\n";
            foreach ($results as $row) {
                echo "Title: " . $row['title'] . " - Count: " . $row['count'] . "\n";
            }
        }
        
        // Also check capital_allocations if relevant? "Pipeline" usually means opportunities.
    }
}
