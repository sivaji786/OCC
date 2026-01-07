<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;

class Search extends ResourceController
{
    protected $format = 'json';

    /**
     * Global search across all modules
     */
    public function index()
    {
        $query = $this->request->getGet('q');
        $type = $this->request->getGet('type') ?? 'all';
        $limit = $this->request->getGet('limit') ?? 20;

        if (empty($query) || strlen($query) < 2) {
            return $this->respond([
                'results' => [],
                'total' => 0,
                'query' => $query,
            ]);
        }

        $results = [];
        $db = \Config\Database::connect();

        // Search Projects
        if ($type === 'all' || $type === 'project') {
            $projects = $db->table('projects')
                ->select('id, name, code, description')
                ->like('name', $query)
                ->orLike('code', $query)
                ->orLike('description', $query)
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($projects as $project) {
                $results[] = [
                    'type' => 'project',
                    'id' => $project['id'],
                    'title' => $project['name'],
                    'subtitle' => $project['code'],
                    'description' => $project['description'],
                    'url' => '/projects/' . $project['id'],
                    'relevance' => $this->calculateRelevance($query, $project['name']),
                ];
            }
        }

        // Search Opportunities
        if ($type === 'all' || $type === 'opportunity') {
            $opportunities = $db->table('opportunities')
                ->select('id, name, client_name, description')
                ->like('name', $query)
                ->orLike('client_name', $query)
                ->orLike('description', $query)
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($opportunities as $opp) {
                $results[] = [
                    'type' => 'opportunity',
                    'id' => $opp['id'],
                    'title' => $opp['name'],
                    'subtitle' => $opp['client_name'],
                    'description' => $opp['description'],
                    'url' => '/pipeline/' . $opp['id'],
                    'relevance' => $this->calculateRelevance($query, $opp['name']),
                ];
            }
        }

        // Search Capital Requests
        if ($type === 'all' || $type === 'capital_request') {
            $requests = $db->table('capital_requests')
                ->select('id, title, description, requested_amount')
                ->like('title', $query)
                ->orLike('description', $query)
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($requests as $request) {
                $results[] = [
                    'type' => 'capital_request',
                    'id' => $request['id'],
                    'title' => $request['title'],
                    'subtitle' => 'Amount: $' . number_format($request['requested_amount']),
                    'description' => $request['description'],
                    'url' => '/capital/requests/' . $request['id'],
                    'relevance' => $this->calculateRelevance($query, $request['title']),
                ];
            }
        }

        // Search Investments
        if ($type === 'all' || $type === 'investment') {
            $investments = $db->table('investments')
                ->select('id, name, description, investment_amount')
                ->like('name', $query)
                ->orLike('description', $query)
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($investments as $investment) {
                $results[] = [
                    'type' => 'investment',
                    'id' => $investment['id'],
                    'title' => $investment['name'],
                    'subtitle' => 'Investment: $' . number_format($investment['investment_amount']),
                    'description' => $investment['description'],
                    'url' => '/investments/' . $investment['id'],
                    'relevance' => $this->calculateRelevance($query, $investment['name']),
                ];
            }
        }

        // Search Resources
        if ($type === 'all' || $type === 'resource') {
            $resources = $db->table('resources')
                ->select('id, name, role, skills')
                ->like('name', $query)
                ->orLike('role', $query)
                ->orLike('skills', $query)
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($resources as $resource) {
                $results[] = [
                    'type' => 'resource',
                    'id' => $resource['id'],
                    'title' => $resource['name'],
                    'subtitle' => $resource['role'],
                    'description' => $resource['skills'],
                    'url' => '/resources/' . $resource['id'],
                    'relevance' => $this->calculateRelevance($query, $resource['name']),
                ];
            }
        }

        // Search Assets
        if ($type === 'all' || $type === 'asset') {
            $assets = $db->table('assets')
                ->select('id, name, serial_number, description')
                ->like('name', $query)
                ->orLike('serial_number', $query)
                ->orLike('description', $query)
                ->limit($limit)
                ->get()
                ->getResultArray();

            foreach ($assets as $asset) {
                $results[] = [
                    'type' => 'asset',
                    'id' => $asset['id'],
                    'title' => $asset['name'],
                    'subtitle' => 'Serial: ' . $asset['serial_number'],
                    'description' => $asset['description'],
                    'url' => '/assets',
                    'relevance' => $this->calculateRelevance($query, $asset['name']),
                ];
            }
        }

        // Sort by relevance
        usort($results, function($a, $b) {
            return $b['relevance'] <=> $a['relevance'];
        });

        // Limit total results
        $results = array_slice($results, 0, $limit);

        return $this->respond([
            'results' => $results,
            'total' => count($results),
            'query' => $query,
        ]);
    }

    /**
     * Get search suggestions (autocomplete)
     */
    public function suggestions()
    {
        $query = $this->request->getGet('q');
        
        if (empty($query) || strlen($query) < 2) {
            return $this->respond([]);
        }

        $db = \Config\Database::connect();
        $suggestions = [];

        // Get top 5 suggestions from each entity
        $projects = $db->table('projects')
            ->select('name')
            ->like('name', $query)
            ->limit(5)
            ->get()
            ->getResultArray();

        foreach ($projects as $project) {
            $suggestions[] = $project['name'];
        }

        $opportunities = $db->table('opportunities')
            ->select('name')
            ->like('name', $query)
            ->limit(5)
            ->get()
            ->getResultArray();

        foreach ($opportunities as $opp) {
            $suggestions[] = $opp['name'];
        }

        // Remove duplicates and limit
        $suggestions = array_unique($suggestions);
        $suggestions = array_slice($suggestions, 0, 10);

        return $this->respond($suggestions);
    }

    /**
     * Calculate relevance score
     */
    protected function calculateRelevance($query, $text)
    {
        $query = strtolower($query);
        $text = strtolower($text);

        // Exact match
        if ($text === $query) {
            return 1.0;
        }

        // Starts with query
        if (strpos($text, $query) === 0) {
            return 0.9;
        }

        // Contains query
        if (strpos($text, $query) !== false) {
            return 0.7;
        }

        // Similar words
        similar_text($query, $text, $percent);
        return $percent / 100;
    }
}
