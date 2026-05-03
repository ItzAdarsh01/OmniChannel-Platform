<?php

namespace App\Imports;

use App\Models\VipNotoConsumer;
use Illuminate\Support\Facades\Http;
use Maatwebsite\Excel\Concerns\ToModel;

class VipConsumerImport implements ToModel
{
    public $inserted = 0;
    public $skipped = 0;
    public $vipNumbers = [];
    public $dialerResponse = null;
    public $dialerError = null;

    public function model(array $row)
    {
        if ($row[0] == 'Sr No') return null;

        $number = preg_replace('/\D/', '', $row[1]);

        if (strlen($number) < 10) {
            $this->skipped++;
            return null;
        }

        if (VipNotoConsumer::where('mobile_no', $number)->exists()) {
            $this->skipped++;
            return null;
        }

        $type = strtolower($row[2]) == 'vip' ? 1 : 2;

        if ($type == 1) {
            $this->vipNumbers[] = $number;
        }

        $this->inserted++;

        return new VipNotoConsumer([
            'mobile_no' => $number,
            'consumer_no' => '',
            'type' => $type,
            'status' => strtolower($row[3]),
        ]);
    }

    public function sendToDialer()
    {
        if (!empty($this->vipNumbers)) {
            try {
                $response = Http::post('http://49.50.73.170/cyserve/add-vip-numbers_api.php', [
                    'numbers' => array_values(array_unique($this->vipNumbers))
                ]);

                $this->dialerResponse = $response->json();

            } catch (\Exception $e) {
                $this->dialerError = $e->getMessage();
            }
        }
    }
}