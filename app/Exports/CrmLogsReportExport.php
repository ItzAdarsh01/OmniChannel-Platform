<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Carbon\Carbon;
use DB;

class CrmLogsReportExport implements FromCollection, WithHeadings
{
    protected $crmlogs;

    public function __construct($crmlogs)
    {
        $this->crmlogs = $crmlogs;
    }

    public function collection()
    {
        return $this->crmlogs->map(function ($crmlog) {
            return [
                'User' => DB::table('users')->where('id', $crmlog->user_id)->value('name'),
                'URL' => $crmlog->url,
                'User Agent' => $crmlog->user_agent,
                'IP' => $crmlog->ip,
                'Method' => $crmlog->method,
                'Created At' => $crmlog->created_at,
                'Updated At'=>$crmlog->updated_at, 
            ];
        });
    }

    public function headings(): array
    {
        return [
            'User','URL', 'User Agent', 'IP', 'Method', 'Created At', 'Updated At'
        ];
    }
}
