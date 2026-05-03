<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class CrmLogsReportExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading
{
    use Exportable;

    protected $fromDate;
    protected $toDate;

    public function __construct($fromDate = null, $toDate = null)
    {
        $this->fromDate = $fromDate;
        $this->toDate = $toDate;
    }

    public function query()
    {
        $query = DB::table('crm_logs')
            ->leftJoin('users', 'crm_logs.user_id', '=', 'users.id')
            ->select(
                'crm_logs.url',
                'crm_logs.user_agent',
                'crm_logs.ip',
                'crm_logs.method',
                'crm_logs.created_at',
                'crm_logs.updated_at',
                'users.name as user_name'
            );

        if ($this->fromDate) {
            $query->whereDate('crm_logs.created_at', '>=', $this->fromDate);
        }

        if ($this->toDate) {
            $query->whereDate('crm_logs.created_at', '<=', $this->toDate);
        }

        return $query->orderBy('crm_logs.created_at', 'desc');
    }

    public function map($row): array
    {
        return [
            $row->user_name,
            $row->url,
            $row->user_agent,
            $row->ip,
            $row->method,
            $row->created_at,
            $row->updated_at,
        ];
    }

    public function headings(): array
    {
        return ['User', 'URL', 'User Agent', 'IP', 'Method', 'Created At', 'Updated At'];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
