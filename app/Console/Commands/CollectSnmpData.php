<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\SnmpService;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CollectSnmpData extends Command
{
    protected $signature = 'snmp:collect';
    protected $description = 'Collect SNMP data and store it in database';

    public function handle(SnmpService $snmp)
    {
        $devices = [
            [
                'host' => '111.118.176.190',
                'community' => 'public',
                'name' => 'Linux Server',
            ]
        ];

        foreach ($devices as $device) {
            try {
                // Uptime
                $uptime_str = $snmp->get($device['host'], $device['community'], '1.3.6.1.2.1.25.1.1.0');
                $uptime = 'N/A';
                if ($uptime_str && preg_match('/\((\d+)\)/', $uptime_str, $matches)) {
                    $ticks = $matches[1];
                    $seconds = $ticks / 100;
                    $days = floor($seconds / 86400);
                    $hours = floor(($seconds % 86400) / 3600);
                    $minutes = floor(($seconds % 3600) / 60);
                    $uptime = "{$days}d {$hours}h {$minutes}m";
                }

                // CPU
                $cpu_str = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.3.3.1.2.196608');
                $cpu = intval(trim(str_replace(['"', 'STRING:', 'INTEGER:'], '', $cpu_str)));
                $cpu_idle = 100 - $cpu;

                // Memory
                $mem_total_raw = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.2.3.1.5.1');
                $mem_used_raw = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.2.3.1.6.1');
                $mem_unit_raw = snmpget($device['host'], $device['community'], '1.3.6.1.2.1.25.2.3.1.4.1');

                preg_match('/\d+$/', $mem_total_raw, $m1);
                preg_match('/\d+$/', $mem_used_raw, $m2);
                preg_match('/\d+$/', $mem_unit_raw, $m3);

                $total_units = intval($m1[0] ?? 0);
                $used_units = intval($m2[0] ?? 0);
                $unit_bytes = intval($m3[0] ?? 1024);

                $total_mb = round(($total_units * $unit_bytes) / 1024 / 1024, 2);
                $used_mb = round(($used_units * $unit_bytes) / 1024 / 1024, 2);
                $free_mb = round($total_mb - $used_mb, 2);

                // Store in DB
                DB::table('snmp_logs')->insert([
                    'device_name' => $device['name'],
                    'host'        => $device['host'],
                    'uptime'      => $uptime,
                    'cpu'         => "{$cpu_idle}% idle",
                    'mem'         => "{$free_mb} MB free of {$total_mb} MB",
                    'checked_at'  => Carbon::now(),
                ]);

                $this->info("SNMP data stored for {$device['name']} at " . now());
            } catch (\Exception $e) {
                $this->error("SNMP failed for {$device['name']}: " . $e->getMessage());
            }
        }
    }
}
