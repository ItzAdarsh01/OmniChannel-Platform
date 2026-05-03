<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    use HasFactory;
    protected $fillable = [
        'module_name',
        'module_description',
        'is_submodule',
        'module_id',
        'issort',
    ];
    protected static function booted()
    {
        static::creating(function ($module) {
            // Automatically increment 'issort' before creating a new record
            $lastModule = Module::max('issort'); // Get the maximum 'issort' value
            $module->issort = $lastModule ? $lastModule + 1 : 1; // Increment or start from 1 if none exists
        });
    }
}
