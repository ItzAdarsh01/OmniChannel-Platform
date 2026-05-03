<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'gujarati_name',
        'icon',
        'typeofcomplaint_id',
        'parent_id',
    ];

    // Define the relationship for subcategories
    public function subcategories() 
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // Optionally, you can define a parent category relation as well
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
