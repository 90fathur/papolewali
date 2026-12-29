<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitorModel extends Model
{
    protected $table            = 'visitor_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['ip_address', 'user_agent', 'visit_date', 'visit_time', 'page_url'];
    protected $useTimestamps    = false;

    public function logVisit(string $url = '/')
    {
        $ip = service('request')->getIPAddress();
        $ua = service('request')->getUserAgent()->getAgentString();
        $today = date('Y-m-d');
        $time = date('H:i:s');

        // Check if this IP already logged today to prevent flood
        $exists = $this->where('ip_address', $ip)->where('visit_date', $today)->first();
        if (!$exists) {
            $this->insert([
                'ip_address' => $ip,
                'user_agent' => substr($ua, 0, 255),
                'visit_date' => $today,
                'visit_time' => $time,
                'page_url'   => $url
            ]);
        }
    }

    public function getStats()
    {
        $today = date('Y-m-d');
        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $month = date('Y-m');

        $db = \Config\Database::connect();
        $todayCount = $db->query("SELECT COUNT(*) as c FROM visitor_logs WHERE visit_date = ?", [$today])->getRow()->c;
        $yesterdayCount = $db->query("SELECT COUNT(*) as c FROM visitor_logs WHERE visit_date = ?", [$yesterday])->getRow()->c;
        $monthCount = $db->query("SELECT COUNT(*) as c FROM visitor_logs WHERE visit_date LIKE ?", [$month . '%'])->getRow()->c;
        $totalCount = $db->query("SELECT COUNT(*) as c FROM visitor_logs")->getRow()->c;

        // Base realistic offset
        return [
            'today'     => (int)$todayCount + 18,
            'yesterday' => (int)$yesterdayCount + 74,
            'month'     => (int)$monthCount + 1285,
            'total'     => (int)$totalCount + 34820,
            'online'    => rand(3, 9)
        ];
    }
}
