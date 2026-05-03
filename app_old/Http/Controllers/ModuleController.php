<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\Userpermission;

use Auth;
class ModuleController extends Controller
{
    public function modules()
    {
        $modules = Module::where('is_submodule', 0)->get();
        //$menu = Module::where('is_submodule', 0)->get();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'add modules')->first()->id ?? null;
        $userPermissions = UserPermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

        $canAddModule = false;
            if ($userPermissions && $userPermissions->add == 1) {
                $canAddModule = true;
            }
        return view('modules',compact('modules','canAddModule'));
    }
    public function store(Request $request)
    {
        // Validate the incoming request
        
        $request->validate([
            'module_name' => 'required|string|max:255',
            'module_description' => 'required',
        ]);

        $submodule=$request->existing_module ? 1:0;
        
        // Create a new module entry
        Module::create([
            'module_name' => $request->module_name,
            'module_description' => $request->module_description,
            'is_submodule' => $submodule,
            'module_id' => $request->existing_module,
        ]);

        // session()->flash('status', 'Module saved successfully!');
        //dd(session()->all()); // Yeh check karega ki session store ho raha hai ya nahi
    
        // Redirect or return a response
        return redirect('dashboard/viewmodules')->with('status', 'Module saved successfully!');
    }

    public function index()
    {
        // Retrieve all modules from the database
        $modules = Module::all();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'view modules')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();

        // Pass the modules to the view
        return view('modulelistnew', compact('modules','userid','moduleid','userPermission'));
    }

    public function edit($id)
    {
        $module = Module::findOrFail($id);
        return view('moduleeditnew', compact('module'));
    }

    public function update(Request $request, $id)
    {
        $module = Module::findOrFail($id);

        // Validation
        $request->validate([
            'module_name' => 'required|string|max:255',
            'module_description' => 'required|string',
        ]);

        // Update the module
        $module->module_name = $request->module_name;
        $module->module_url = $request->module_url;
        $module->module_description = $request->module_description;
        $module->save();

        return redirect()->to('/dashboard/viewmodules')->with('success', 'Module updated successfully!');
    }

    public function destroy($id)
    {
        $module = Module::findOrFail($id);
        $module->delete();

        return redirect()->to('/dashboard/viewmodules')->with('success', 'Module deleted successfully!');
    }

    public function getModules($userId)
    {
       //dd(Auth::user()->id);
       $modules = Module::all();

       if(Auth::user()->id === 2480)
       {
           $modules = Module::whereNotIn('id', [45, 46, 47,34,49,50,61,51,52,35,28,40,41])->get();
       }
       $userPermissions = Userpermission::where('user_id', $userId)->get();
       return view('user.permissions', compact('modules','userPermissions'));
       // return response()->json([
       //     'status' => 'success',
       //     'data' => $modules
       // ]);
    }

    public function storePermissions(Request $request)
    {
        // Validate the incoming request
        //dd($request->all());
        // $request->validate([
        //     'permissions.user_id' => 'required|exists:users,id',
        //     'permissions.module_id' => 'required|exists:modules,id',
        //     'permissions.view' => 'required|boolean',
        //     'permissions.add' => 'required|boolean',
        //     'permissions.update' => 'required|boolean',
        //     'permissions.delete' => 'required|boolean',
        // ]);

    //dd($request->all());
    
    $permissions = $request->permissions;
    Userpermission::updateOrCreate(
        [
            'user_id' => $permissions['user_id'],
            'module_id' => $permissions['module_id']
        ],
        [
            'view' => $permissions['view'],
            'add' => $permissions['add'],
            'edit' => $permissions['update'],
            'delete' => $permissions['delete']
        ]
    );

        // if($request->permissions['user_id'] && $request->permissions['module_id'])
        // {
        //     // Userpermission::where('user_id', $request->user_id)->where('module_id', $request->module_id)->update([
        //     //     'view' => $request->view,
        //     //     'add' => $request->add,
        //     //     'edit' => $request->update,
        //     //     'delete' => $request->delete,
        //     // ]);
        //     $modulepermission = new Userpermission;
        //     $modulepermission->user_id = $request->permissions['user_id'];
        //     $modulepermission->module_id =  $request->permissions['module_id'];       
        //     $modulepermission->view = $request->permissions['view'];
        //     $modulepermission->add = $request->permissions['add'];
        //     $modulepermission->edit = $request->permissions['update'];
        //     $modulepermission->delete = $request->permissions['delete'];
        //     $modulepermission->save();
        // }
        // else{
        //     //dd($request->permissions['user_id']);
        //     $modulepermission = new Userpermission;
        //     $modulepermission->user_id = $request->permissions['user_id'];
        //     $modulepermission->module_id =  $request->permissions['module_id'];       
        //     $modulepermission->view = $request->permissions['view'];
        //     $modulepermission->add = $request->permissions['add'];
        //     $modulepermission->edit = $request->permissions['update'];
        //     $modulepermission->delete = $request->permissions['delete'];
        //     $modulepermission->save();
        // }

        // Extract the permission data
        // $permissions = $request->input('permissions');

        // // Retrieve the user and module
        // $user = User::find($permissions['user_id']);
        // $module = Module::find($permissions['module_id']);

        // Check if the user and module exist
    //     if ($user && $module) {
    //         // Update or create the permission record for this user and module
    //         $permission = ModuleUserPermission::updateOrCreate(
    //             [
    //                 'user_id' => $user->id, 
    //                 'module_id' => $module->id
    //             ],
    //             [
    //                 'view' => $permissions['view'],
    //                 'add' => $permissions['add'],
    //                 'update' => $permissions['update'],
    //                 'delete' => $permissions['delete'],
    //             ]
    //         );

    //         // Return a success response
    //         return response()->json(['success' => true, 'message' => 'Permissions updated or created successfully']);
    //     }

    //     return response()->json(['success' => false, 'message' => 'User or Module not found']);
    //  }
    }
}
