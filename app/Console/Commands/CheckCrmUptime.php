<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\Models\SystemDowntime;

class CheckCrmUptime extends Command
{
    protected $signature = 'system:check-uptime';
    protected $description = 'Check CRM uptime and record downtime reason';

    public function handle()
    {
        $crmUrl = 'https://dgvclcrm.cyfuture.cloud/health-check';

        try {
            // Step 1: Check if internet (network) is working
            // SystemDowntime::create([
            //     'issue_type' => 'network',
            //     'description' => 'test',
            //     'start_time' => now(),
            // ]);
            if ( ! $this->ping('8.8.8.8')) {
                $this->logDowntime('network', 'Internet connection issue');
                return;
            }

            // Step 2: Try to access CRM health-check
            $response = Http::timeout(10)
                                ->withoutVerifying() // ignore SSL cert errors
                                ->get($crmUrl);


            if ($response->successful()) {
                // If CRM is up, close any previous downtime
                $this->closeLastDowntime();
            } else {
                $this->logDowntime('code', 'CRM returned error ' . $response->status());
            }
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            // Server unreachable
            $this->logDowntime('server', 'Server not reachable: ' . $e->getMessage());
        } catch (\Exception $e) {
            // Any unexpected issue
            \Log::error('Error occured: ' . $e->getMessage());
            $this->logDowntime('code', 'Unexpected error: ' . $e->getMessage());
        }
    }

    private function ping($host)
    {
        $pingResult = exec("ping -c 1 $host", $output, $status);
        return $status === 0;
    }

    private function logDowntime($type, $desc)
    {
        $last = SystemDowntime::whereNull('end_time')->latest()->first();

        if (!$last) {
            SystemDowntime::create([
                'issue_type' => $type,
                'description' => $desc,
                'start_time' => now(),
            ]);
        }
    }

    private function closeLastDowntime()
    {
        $last = SystemDowntime::whereNull('end_time')->latest()->first();
        if ($last) {
            $last->update(['end_time' => now()]);
        }
    }
}
