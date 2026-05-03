<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\Module;
use App\Models\Userpermission;
use Auth;
class RoleController extends Controller
{
    public function list()
    {
        $roles = Role::all();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'role')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('role.list',compact('roles','userid','moduleid','userPermission'));
    }

    public function add()
    {
        return view('role.add');
    }

    public function insert(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'role' => 'required|string|max:255',
            'description' => 'required',
        ]);
        // if ($validator->fails()) {
        //     Log::error('Validation failed:', $validator->errors()->all());
        //     dd($validator->errors()->all());  // Dump errors to inspect
        // }

        Role::create($request->all());
       
        return redirect()->route('dashboard.role')->with('success', 'role added successfully!');
    }

    public function edit($id)
    {
        $role = Role::findOrFail($id);
        return view('role.edit', compact('role'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|string|max:255',
            'description' => 'required',
        ]);

        $role = Role::findOrFail($id);
        $role->update($request->all());

        return redirect()->route('dashboard.role')->with('success', 'role updated successfully!');
    }

    public function delete($id)
    {
        $role = Role::findOrFail($id);
        $role->delete();

        return redirect()->route('dashboard.role')->with('success', 'role deleted successfully!');
    }

}
