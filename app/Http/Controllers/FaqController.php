<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Http\Request;
use Auth;
use App\Models\Location_master;

class FaqController extends Controller
{
    // Display all FAQs
    // public function index()
    // {
    //     $twoDaysAgo = date('Y-m-d H:i:s', strtotime('-2 days'));
    //     $faqs= Faq::where('updated_at', '>=',$twoDaysAgo)->orderBy('updated_at','desc')->get();
    //     //   dd($query->toSql(), $query->getBindings());
    //     $userid=Auth::user()->id;
    //     $moduleid = Module::where('module_name', 'faqs')->first()->id ?? null;
    //     $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
    //     return view('faq.index', compact('faqs','userid','moduleid','userPermission'));
    // }
    public function index(Request $request)
{
    // Last 2 days
    $twoDaysAgo = now()->subDays(2);

    // Filter selected circle code
    $selectedCircle = $request->circle;

    // Fetch distinct circles (code + name)
    $circles = Location_master::select('co_code', 'co_name')
                ->distinct()
                ->get();

    // Circle-wise FAQ count (last 2 days)
    $circleCounts = [];
    foreach ($circles as $circle) {
        $circleCounts[$circle->co_code] = Faq::where('circle', $circle->co_code)
                                ->where('updated_at', '>=', $twoDaysAgo)
                                ->count();
    }

    // Fetch FAQs (with circle code filter)
    $faqs = Faq::where('updated_at', '>=', $twoDaysAgo)
                ->when($selectedCircle, function ($query) use ($selectedCircle) {
                    return $query->where('circle', $selectedCircle);
                })
                ->orderBy('updated_at', 'desc')
                ->get();

    // Permission
    $userid = Auth::id();
    $moduleid = Module::where('module_name', 'faqs')->value('id');
    $userPermission = Userpermission::where('user_id', $userid)
                    ->where('module_id', $moduleid)
                    ->first();

    return view('faq.index', compact(
        'faqs',
        'userid',
        'moduleid',
        'userPermission',
        'circles',
        'circleCounts',
        'selectedCircle'
    ));
}



    // Show the form to add a new FAQ
    public function create()
    {
        return view('faq.create');
    }

    // Store the new FAQ
    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
            // 'circle' => 'required',
        ]);
    

        Faq::create($request->all());

        return redirect()->route('faqs.index')->with('success', 'FAQ added successfully!');
    }

    // Show the form to edit an existing FAQ
    public function edit($id)
    {
        $faq = Faq::findOrFail($id);
        return view('faq.edit', compact('faq'));
    }

    // Update the FAQ
    public function update(Request $request, $id)
    {
        $request->validate([
            'question' => 'required|string|max:255',
            'answer' => 'required|string',
        ]);

        $faq = Faq::findOrFail($id);
        $faq->update($request->all());

        return redirect()->route('faqs.index')->with('success', 'FAQ updated successfully!');
    }

    // Delete an FAQ

    public function destroy($id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('faqs.index')->with('success', 'FAQ deleted successfully!');
    }
    
}
