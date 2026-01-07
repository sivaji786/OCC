<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class VerifyTables extends Controller
{
    public function index()
    {
        $db = \Config\Database::connect();
        $tables = $db->listTables();
        echo "Tables found: " . implode(", ", $tables);
    }
}
