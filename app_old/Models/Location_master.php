<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location_master extends Model
{
    use HasFactory;
    protected $table='location_master';
    protected $fillable=['id','hocode','honame','cocode','coname','docode','doname','sdocode','sdoname','district','taluka','area','created_at','updated_at'];

    public static function getDistrictsWithTalukasAndAreas($districtID=null)
    {
        $exit = self::where('sdo_code',$districtID)->count();
        $query = self::select('district', 'taluka', 'area');
        if($exit !=0){
            if (!is_null($districtID)) {
                $query->where('sdo_code', $districtID);
            }
        }
         $query->orderBy('district')
          ->orderBy('taluka')
          ->orderBy('area');
        return $query->get()
            ->groupBy('district')
            ->map(function ($district) {
                return $district->groupBy('taluka')->map(function ($taluka) {
                    return $taluka->pluck('area')->unique()->values();
                });
            });
    }
}