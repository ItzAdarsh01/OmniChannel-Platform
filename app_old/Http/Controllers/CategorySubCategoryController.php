<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use DB;

class CategorySubCategoryController extends Controller
{
    public function indexCategory(Request $request){
        //dd($request->all());
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'typeofcomplaint_id' => 'required',
                'name' => 'required|string|max:255',
                'gujarati_name' => 'required|string|max:255',
                'icon' => 'required|string|max:255',
            ]);
    
            if ($request->has('id')) {
                // UPDATE
                $category = Category::findOrFail($request->id);
                $category->update($validated);
                return redirect()->back()->with('success', 'Category updated successfully.');
            } else {
                // CREATE
                Category::create($validated);
                return redirect()->back()->with('success', 'Category created successfully.');
            }
        }
        $typelist = DB::table('type_of_complaint')->get();
        $categories = Category::whereNull('parent_id')->get();
        $editCategory = null;
    
        if ($request->has('edit')) {
            $editCategory = Category::findOrFail($request->edit);
        }
        return view('categories.category',compact('categories', 'typelist','editCategory'));
    }
   
    public function indexSubCategory(Request $request){
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'parent_id' => 'required',
                'name' => 'required|string|max:255',
                'gujarati_name' => 'required|string|max:255',
                'icon' => 'required|string|max:255',
            ]);
            if ($request->has('id')) {
                DB::table('categories')
                    ->where('id', $request->id)
                    ->update($validated);
                return redirect()->back()->with('success', 'Type updated successfully.');
            } else {
                DB::table('categories')->insert($validated);
                return redirect()->back()->with('success', 'Type created successfully.');
            }
        }
        $Catlist = Category::whereNull('parent_id')->get();
        $categories = Category::whereNotNull('parent_id')->get();
        $editCategory = null;
    
        if ($request->has('edit')) {
            $editCategory = Category::findOrFail($request->edit);
        }
        return view('categories.subcategory',compact('Catlist', 'categories', 'editCategory'));
    }
    public function indexTypeOfComplaint(Request $request){

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'name_en' => 'required|string|max:255',
                'name_gu' => 'required|string|max:255',
                'icon_name' => 'required|string|max:255',
            ]);
            if ($request->has('id')) {
                DB::table('type_of_complaint')
                    ->where('id', $request->id)
                    ->update($validated);
                return redirect()->back()->with('success', 'Type updated successfully.');
            } else {
                DB::table('type_of_complaint')->insert($validated);
                return redirect()->back()->with('success', 'Type created successfully.');
            }
        }
        $list = DB::table('type_of_complaint')->get();
        $edit = null;
        if ($request->has('edit')) {
            $edit = DB::table('type_of_complaint')->where('id', $request->edit)->first();
        }
        return view('categories.typeofcomplaint',compact('list', 'edit'));
    }
}
