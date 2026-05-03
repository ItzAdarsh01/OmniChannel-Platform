<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoryChangeForComplaintController extends Controller
{
    public function index(Request $request)
{
     if ($request->has('complain_no')) 
     {
    $typelist = DB::table('type_of_complaint')->get();
    $categories = Category::whereNull('parent_id')->get();
    $subcategories = collect(); // default empty
    $complaintData = null;

   
    
        $complaintData = DB::table('complaint_master')
                            ->where('complain_no', $request->complain_no)
                            ->first();

        // Only runs if above returns didn't happen
        $category_id = DB::table('complaint_master')
            ->join('categories', function($join) {
                $join->on('complaint_master.category', '=', 'categories.name')
                     ->orOn('complaint_master.category', '=', 'categories.gujarati_name');
            })
            ->where('complaint_master.complain_no', $request->complain_no)
            ->value('categories.id');

        $subcategories = Category::where('parent_id', $category_id)->get();
        return view('categorychangeforcomplaint.change-category', compact('typelist', 'categories', 'subcategories', 'complaintData'));
    }

    else
    {
        return view('categorychangeforcomplaint.change-category');
    }

    
}

public function updateCategory(Request $request)
{
    $validated = $request->validate([
        'complaint_id' => 'required|exists:complaint_master,id',
        'typeofcomplaint_id' => 'required|exists:type_of_complaint,id',
        'category' => 'required|exists:categories,name',
        'subcategory' => 'required|exists:categories,name',
    ]);

    $complaintNumber = DB::table('complaint_master')
        ->where('id', $validated['complaint_id'])
        ->value('complain_no');

    DB::table('complaint_master')
        ->where('id', $validated['complaint_id'])
        ->update([
            'complain_type_id' => $validated['typeofcomplaint_id'],
            'category' => $validated['category'],
            'subcategory' => $validated['subcategory'],
            'updated_at' => now()
        ]);

        // dd(session()->all());

    return redirect()->back()->with('success', 'Complaint category updated successfully!');
}

}
