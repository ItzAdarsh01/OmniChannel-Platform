<?php 
namespace App\Services;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
class ComplaintFilterService
{
    public function applyRoleFilters(Builder $query, int $userRoleId, int $userId): Builder
    {
        //dd($userRoleId);
        switch ($userRoleId) {
            case 8:
                $query->join('complaint_assigned as ca', 'cm.id', '=', 'ca.complaint_id')
                        ->where(function ($q) use ($userId) {
                            $q->where('cm.user_master_id', $userId)
                            ->orWhere('ca.assigned_user_id', $userId);
                        });
                break;
            case 4:
                $query->where(function ($q) use ($userId) {
                    $q->where(function ($subQ) use ($userId) {
                        $subQ->where('cm.user_master_id', $userId)
                             ->where('cm.user_role_id', 4);
                    })->orWhere('cm.user_role_id', 8);
                });
                break;
            case 2:
            case 12:
                $query->where(function ($q) {
                        $q->whereIn('cm.complaint_source', [1,2,3,4])
                        ->orWhere('cm.user_role_id', 8);
                    });
                break;
            case 9:
            case 11:
                $query->leftJoin('complaint_assigned as ca', 'cm.id', '=', 'ca.complaint_id')
                      ->where(function ($q) use ($userId) {
                          $q->where('cm.user_master_id', $userId)
                            ->orWhere('ca.assigned_user_id', $userId);
                      });
                break;

            case 10:
            // Custom logic for Technical Officer
            // Step 1: Get subdivision code of the current technical officer
            $subdivisionCode = DB::table('user_extended')
                ->where('user_id', $userId)
                ->value('sdo_code'); 

            if ($subdivisionCode) {
                // Step 2: Get all user_ids with the same subdivision code
                $userIds = DB::table('user_extended')
                    ->where('sdo_code', $subdivisionCode)
                    ->pluck('user_id');

                // Step 3 & 4: Join complaint_assigned to get complaints assigned to these users
                $query->join('complaint_assigned as coa', 'cm.id', '=', 'coa.complaint_id')
                      ->whereIn('coa.assigned_user_id', $userIds);
            } else {
                // Fallback if no subdivision code found, no complaints
                $query->whereRaw('0 = 1'); // This will return empty result
            }
            break;

            case 13:
                $query->join('user_extended as ue', function ($join) {
                          $join->on('cm.co_code', '=', 'ue.co_code');
                      })
                      ->where(function ($q) use ($userId) {
                          $q->where(function ($subQ) {
                              $subQ->whereNotNull('cm.do_code')
                                   ->whereColumn('cm.do_code', 'ue.do_code');
                          })
                          ->orWhere(function ($subQ) {
                              $subQ->whereNull('ue.do_code')
                                   ->whereColumn('cm.co_code', 'ue.co_code');
                          })
                          ->orWhere('cm.user_master_id', $userId);
                      })
                      ->where('ue.user_id', $userId);
                break;
        }

        return $query;
    }
}
