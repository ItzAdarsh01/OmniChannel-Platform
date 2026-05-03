<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;

class VipConsumerTemplateExport implements WithHeadings
{
    public function headings(): array
    {
        return [
            'Sr No',
            'Mobile Number',
            'Customer Type (VIP/Notorious)',
            'Status (Open/Close)',
        ];
    }
}