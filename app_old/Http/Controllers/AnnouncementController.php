<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;
use App\Models\Module;
use App\Models\Userpermission;
use Auth;
class AnnouncementController extends Controller
{
    public function index()
    {
        $twoDaysAgo = date('Y-m-d H:i:s', strtotime('-2 days'));
        $announcements = Announcement::with('creator')->where('updated_at', '>=', $twoDaysAgo)->orderBy('updated_at', 'desc')->get();
        // $announcements = Announcement::all();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'announcements')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('announcement.index', compact('announcements','userid','moduleid','userPermission'));
    }

    // Show the form to add a new Announcement
    public function create()
    {
        return view('announcement.create');
    }

    // Store the new Announcement
    public function store(Request $request)
    {
        $userid = Auth::user()->id;
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // $filePath = null;  // Default value for attachment

        //     if ($request->hasFile('attachment')) {
        //         $file = $request->file('attachment');
        //         // Store the file in the "public/attachments" folder within the storage directory
        //         $filePath = $file->store('attachments', 'public');  // 'public' uses the storage/app/public disk
        //     }

        Announcement::create([
            'title' => $request->title,
            'description' => $request->description,
            'created_by' => $userid,
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement added successfully!');
    }

    // Show the form to edit an existing Announcement
    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        // echo "<pre>";
        // print_r($announcement->attachment);
        // die;
        return view('announcement.edit', compact('announcement'));
    }

    // Update the Announcement
    public function update(Request $request, $id)
    {
        //dd($request->all());
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
        ]);
        //dd($request->all());

         $announcement = Announcement::findOrFail($id);
        // $filePath = $announcement->attachment;  // Default value for attachment

        //     if ($request->hasFile('attachment')) {
        //         $file = $request->file('attachment');
        //         // Store the file in the "public/attachments" folder within the storage directory
        //         $filePath = $file->store('attachments', 'public');  // 'public' uses the storage/app/public disk
        //     }
        $announcement->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('announcements.index')->with('success', 'Announcement updated successfully!');
    }

    // Delete an Announcement
    public function destroy($id)
    {
        $Announcement = Announcement::findOrFail($id);
        $Announcement->delete();

        return redirect()->route('announcements.index')->with('success', 'Announcement deleted successfully!');
    }
}
