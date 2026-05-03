<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Module;
use App\Models\Userpermission;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\UserExtended;

use Auth;


class UserController extends Controller
{
    public function index()
    {
       // dd(Auth::user());
        $users = User::all();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'users')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('user.index',compact('users','userid','moduleid','userPermission'));
    }

    public function getAllUsers()
    {    
        
        $id= Auth::user()->id;
        $users = User::with('role')->whereIn('status',[0,1])->get();
    
        
        // Check if a user with ID 2480 exists in the collection
        if ($id == 2480)  {
            // If the user with ID 2480 is found, exclude user with ID 1
            $users = User::with('role')->where('id', '!=', 1)->get();
        }
        // Return the users as JSON response
        return response()->json([
            'success' => true,
            'data' => $users
        ], 200);
    }


    public function create()
    {
        $roles = Role::all();
        return view('user.add',compact('roles'));
    }

    public function createuser(Request $request)
    {
            // Validate the incoming data
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email|max:255',
            'password' => 'required|string',
            'mobile' => 'required|max:10|unique:users,mobile_no',
             
        ]);

        // Create the user

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'mobile_no' => $request->mobile,
            'role_id' => $request->role_id,
            'password' => Hash::make($request->password)
        ]);

        
        return response()->json([
            'message' => 'User created successfully!',
            'user' => $user,
        ], 201);
    }

    public function getUserById($id)
    {
        $user = User::find($id);
        //dd($user->password);
        if ($user) {
            return response()->json([
                'status' => 'success',
                'data' => $user
            ], 200); 
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404); 
        }
    }

    public function edit()
    {
        $roles = Role::all();
        return view('user.edit',compact('roles'));
    }
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255|unique:users,email,' . $id,
            'role_id' => 'required',
            'password' => 'nullable',
            'vehicle_no' => ['nullable', 'string', 'max:255', 'regex:/^[A-Za-z]{2}/'],
        ]);
        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->email = $request->email;
        $user->role_id = $request->role_id;
        $user->vehicle_no = $request->vehicle_no;
        // Only update password if it's provided
        if ($request->password) {
            $user->password = bcrypt($request->password);
        }
        $user->save();
        return response()->json([
            'message' => 'User updated successfully!',
            'data' => $user
        ]);
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'message' => 'User not found.',
            ], 404);
        }
        //$user->delete();
        $user->update(['status' => 2]);
        return response()->json([
            'message' => 'User deleted successfully!',
        ], 200);
    }
    public function permissions()
    {
        // dd(Auth::user());
        return view('user.permissions');
    }
    public function ManageDgvclUsers()
    {
        $users = User::all();
        $userid=Auth::user()->id;
        $moduleid = Module::where('module_name', 'users')->first()->id ?? null;
        $userPermission = Userpermission::where('user_id', $userid)->where('module_id', $moduleid)->first();
        return view('user.managedgvclusers',compact('users','userid','moduleid','userPermission'));
    }

    public function CreateDgvclUser()
    {
        // $roles = Role::all();
        return view('user.createdgvclusers');
    }
    public function getDgvclUserDetails(Request $request)
    {
           
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'password' => 'required|string|min:3',
            'role_id' => 'required|integer',
            'honame' =>'nullable|integer',
            'coname' =>'nullable|integer',
            'doname' =>'nullable|integer',
            'sdoname' =>'nullable|integer',
            'vehicle_no' => 'nullable|string|max:255',
        ]);

        // dd($validated);
        // Create the user and store in the 'users' table
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Hash the password
            'role_id' => $validated['role_id'],
            'vehicle_no' => $validated['vehicle_no'] ?? null,
        ]);

        // Now create the user extended record with user_id and other details
        UserExtended::create([
            'user_id' => $user->id,
            'ho_code' => $validated['honame'] ?? null,
            'co_code' => $validated['coname'] ?? null,
            'do_code' => $validated['doname'] ?? null,
            'sdo_code' => $validated['sdoname'] ?? null,
            'type' =>$validated['role_id'],
        ]);

        // Return a response indicating success
        return response()->json([
            'message' => 'User created successfully!',
            'user' => $user,
        ], 201);
    }

    public function changePassword(Request $request)
    {
        $cookieHeader = $request->header('cookie');
        // Extract the mobile_number cookie manually
        preg_match('/mobile_number=([^;]+)/', $cookieHeader, $matches);
        $mobileNumber = $matches[1] ?? null;
        
        $question5 = rand(10,20);
        $question6 = rand(10,20);
        $changecaptchaAnswer = $question5 + $question6;
        return view('change-password',["question5"=>$question5, "question6"=>$question6, "changecaptchaAnswer"=>$changecaptchaAnswer, "mobile_number"=>$mobileNumber]);
    }
    public function toggleStatus(Request $request, $id)
        {
            $request->validate([
                'status' => 'required|in:0,1',
            ]);
            $user = User::find($id);
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }
            $user->status = $request->status;
            $user->save();
            return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
        }
    public function toggleLockStatus(Request $request, $id)
        {
            $request->validate([
                'lock_status' => 'required|in:0,1',
            ]);
            $user = User::find($id);
            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }
            $user->is_locked = $request->lock_status;
            $user->save();
            return response()->json(['success' => true, 'message' => 'Status updated successfully.']);
        }

}

