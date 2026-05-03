<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use DB;
use Carbon\Carbon;

class FrtComplaintsReportExport implements FromCollection, WithHeadings
{
    protected $complaintsAssignedToFrt;

    public function __construct($complaintsAssignedToFrt)
    {
        $this->complaintsAssignedToFrt = $complaintsAssignedToFrt;
        $this->locations = DB::table('location_master')->get();
    }

    public function collection()
    {
        return $this->complaintsAssignedToFrt->map(function ($complaint) {
            $circleName = $this->locations->firstWhere('co_code', $complaint->co_code)?->co_name ?? 'N/A';
            $divisionName = $this->locations->firstWhere('do_code', $complaint->do_code)?->do_name ?? 'N/A';
            $subDivisionName = $this->locations->firstWhere('sdo_code', $complaint->sdo_code)?->sdo_name ?? 'N/A';
            $status = match ($complaint->complain_status) {
                '1' => 'Open',
                '2'=> 'Pending',
                '3' => 'Resolved',
                '4' => 'Closed',
                '5' => 'Cancel',
                default => 'Unknown',
            };
            return [
                'Complain Date' => Carbon::parse($complaint->complain_date)->format('d/m/Y H:i:s'),
                'Complaint No' => $complaint->complain_no,
                'Circle Name' =>$circleName,
                'Division Name' =>$divisionName,
                'Sub Division Name' =>$subDivisionName,
                'Consumer No' => $complaint->consumer_no ? $complaint->consumer_no : 'N/A',
                'Mobile No' => $complaint->mobile_no ? $complaint->mobile_no : 'N/A',
                'Description' => $complaint->description,
                'Complainant Name' => $complaint->complainant_name,
                'Location'=>$complaint->exact_location, 
                'Category' =>$complaint->category,
                'SubCategory' =>$complaint->subcategory,
                'Status' =>$status,
                'District' =>$complaint->district,
                'Taluka' =>$complaint->taluka,
                'Area' =>$complaint->area,
                'FRT Name' =>$complaint->frt_name,
                'FRT Mobile No' =>$complaint->mobile_no ? $complaint->mobile_no : 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Complain Date','Complaint No','Circle Name','Division Name','Sub Division Name', 'Consumer No', 'Mobile No', 'Description', 'Complainant Name',
            'Location','Category','SubCategory','Status','District','Taluka','Area','FRT Name','FRT Mobile No'
        ];
    }
}
