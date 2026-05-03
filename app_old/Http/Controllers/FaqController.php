<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Http\Request;
use Auth;

class FaqController extends Controller
{
    // Display all FAQs
    public function index()
    {
        $twoDaysAgo = date('Y-m-d H:i:s', strtotime('-2 days'));
        $faqs= Faq::where('updated_at', '>=',$twoDaysAgo)->orderBy('updated_at','desc')->get();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'faqs')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('faq.index', compact('faqs','userid','moduleid','userPermission'));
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
