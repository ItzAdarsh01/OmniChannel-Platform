<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SnmpService;
use Carbon\Carbon;

class DeviceController extends Controller
{
    // protected $snmp;

    // public function __construct(SnmpService $snmp)
    // {
    //     $this->snmp = $snmp;
    // }


public function index(SnmpService $snmp)
{
    $devices = [
        [
            'host' => '111.118.176.190',
            'community' => 'public',
            'name' => 'Linux Server 1',
            'uptime' => null,
            'cpu' => null,
            'mem' => null,
            'checked_at' => null,
        ]
    ];

    foreach ($devices as &$device) {
        try {
            // -------- Uptime --------
            $uptime_str = $snmp->get($device['host'], $device['community'], '1.3.6.1.2.1.25.1.1.0');
            if ($uptime_str && preg_match('/\((\d+)\)/', $uptime_str, $matches)) {
                $uptime_ticks = $matches[1];
                $uptime_seconds = $uptime_ticks / 100;
                $days = floor($uptime_seconds / 86400);
                $hours = floor(($uptime_seconds % 86400) / 3600);
                $minutes = floor(($uptime_seconds % 3600) / 60);
                $seconds = floor($uptime_seconds % 60);
                $device['uptime'] = "{$days}d {$hours}h {$minutes}m {$seconds}s";
            } else {
                $device['uptime'] = 'N/A';
            }

            // -------- CPU load (1-min avg) --------
            $cpu_load_str = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.3.3.1.2.196608');
            $cpu_load = intval(trim(str_replace(['"', 'STRING:', 'INTEGER:'], '', $cpu_load_str)));
            $cpu_idle = 100 - $cpu_load;
            $device['cpu'] = "{$cpu_idle}% idle";

            // -------- Free memory --------
            $mem_total_raw = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.2.3.1.5.1');
            $mem_used_raw = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.2.3.1.6.1');
            $mem_unit_raw = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.2.3.1.4.1');

            // Extract integer values using a regular expression for a safer approach
            if (preg_match('/\d+$/', $mem_total_raw, $matches_total)) {
                $mem_total_units = intval($matches_total[0]);
            } else {
                $mem_total_units = 0;
            }

            if (preg_match('/\d+$/', $mem_used_raw, $matches_used)) {
                $mem_used_units = intval($matches_used[0]);
            } else {
                $mem_used_units = 0;
            }

            if (preg_match('/\d+$/', $mem_unit_raw, $matches_unit)) {
                $mem_unit_bytes = intval($matches_unit[0]);
            } else {
                $mem_unit_bytes = 1024; // Default to 1024 if resolution fails
            }

            // Calculate and format the output
            if ($mem_total_units > 0 && $mem_unit_bytes > 0) {
                $total_mem_mb = round(($mem_total_units * $mem_unit_bytes) / 1024 / 1024, 2);
                $used_mem_mb = round(($mem_used_units * $mem_unit_bytes) / 1024 / 1024, 2);
                $free_mem_mb = round($total_mem_mb - $used_mem_mb, 2);
                $device['mem'] = "{$free_mem_mb} MB free of {$total_mem_mb} MB";
            } else {
                $device['mem'] = 'N/A';
            }

            $device['checked_at'] = Carbon::now()->format('d-m-Y H:i:s');

        } catch (\Exception $e) {
            \Log::error("SNMP failed for {$device['name']}: " . $e->getMessage());
            $device['uptime'] = 'Error';
            $device['cpu'] = 'Error';
            $device['mem'] = 'Error';
            $device['checked_at'] = Carbon::now()->format('Y-m-d H:i:s');
        }
    }

    return view('snmp.index', compact('devices'));
}

}