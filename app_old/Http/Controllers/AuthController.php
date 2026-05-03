<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use DB;
use Illuminate\Support\Facades\Cookie;

 

class AuthController extends Controller

{
    // User Registration
    public function register(Request $request)
{

    try {

        // Validate input data

        $validatedData = $request->validate([

            'name' => 'required|string|max:255',

            'email' => 'required|string|email|max:255|unique:users',

            'mobile' => 'required|unique:users',

            'password' => 'required|string|min:6',

        ], [

            'name.required' => 'The name field is required.',

            'email.required' => 'The email field is required.',

            'email.email' => 'Please provide a valid email address.',

            'email.unique' => 'This email is already registered.',

            'mobile.required' => 'The mobile field is required',

            'mobile.unique' => 'This mobile number is already registered.',

            'password.required' => 'The password field is required.',

            'password.min' => 'Password must be at least 6 characters long.'

        ]);

 

        // Create user

        $user = User::create([

            'name' => $validatedData['name'],

            'email' => $validatedData['email'],

            'password' => Hash::make($validatedData['password']),

        ]);

 

        // Generate authentication token

        $token = $user->createToken('auth_token')->plainTextToken;
        // Return success response

        return response()->json([

            'status code'=>200,

            'message' => 'User registered successfully',

            'user' => $user,

            'token' => $token

        ], 201);

 

    } catch (\Illuminate\Validation\ValidationException $e) {

        return response()->json(['status code '=>422,'errors' => $e->errors()], 422);

    } catch (\Exception $e) {

        return response()->json(['status code'=>500,'error' => 'Something went wrong. Please try again later.'], 500);

    }

}

//Forgot Password 
public function forgotpassword(Request $request)
{

    $validatedData = $request->validate([
            'forgotmobile_no' => 'required',
            'forgotemailorusename' => 'required',
            'captchaforgot' => 'required',
        ], [
            'forgotmobile_no.required' => 'The mobile number field is required.',
            'forgotemailorusename.required' => 'The email/username field is required.',
            'captchaforgot.required' => 'Please enter captcha.',
        ]);
        
        $sessioncaptchaAnswer = Session::get('captchaAnswer');
        
        // dd($sessioncaptchaAnswer,$request->captchaforgot);
        if($sessioncaptchaAnswer != $request->captchaforgot)
        {
            return response()->json([
                'message' => 'Please check the captcha you have entered.',
                'status_code' =>400,
            ], 400);
        }

        $emailOrUsername = $request->forgotemailorusename;
        $mobile = $request->forgotmobile_no;

        //Check the details in the database
        $exists = DB::table('users')
            ->where(function ($query) use ($emailOrUsername) {
                $query->where('email', $emailOrUsername)
                      ->orWhere('name', $emailOrUsername);
            })
            ->where('mobile_no', $mobile)
            ->exists();

        if ($exists) {
            return response()->json([
                'message' => 'user exists',
                'status_code' =>200,
            ], 200);
            return "User exists";
        } else {
            return response()->json([
                'message' => 'user does not exists',
                'status_code' =>400,
            ], 400);
        }    

}

public function showChangePasswordForm(Request $request)
    {
        // dd($request->cookies->all());
        $mobile_number =$_COOKIE['mobile_number'] ?? null;
        //$mobile_number = $request->cookie('mobile_number'); // Retrieve mobile number from cookie
        return view('change-password', compact('mobile_number'));
    }
public function changepassword (Request $request)
{
    $validatedData = $request->validate([
            'password' => 'required',
            'cpassword' => 'required',
            'mobile_no' => 'required',
            'otp' =>'required',
        ], [
            'password.required' => 'The password field is required.',
            'cpassword.required' => 'The confirm password field is required.',
            'mobile_no.required' => 'Mobile number is not available.',
            'otp.required' => 'OTP is required.',
        ]);

        $password = $request->password;
        $cpassword = $request->cpassword;
        $mobile = $request->mobile_no;
        $otp = $request->otp; // OTP for testing purpose

        // dd($request->all());

        if($otp!='12345')
        {
            return response()->json([
                'message' => 'Incorrect OTP.',
                'status_code' =>400,
            ], 400);
        }

        if($password == $cpassword)
        {
            //Check the details in the database
            $exists = DB::table('users')
                        ->where('mobile_no', $mobile)
                        ->exists();

            if ($exists) {

            //Update the password for this user   

            User::where('mobile_no', $mobile)->update([
                            'password' => Hash::make($password)
            ]); 
            cookie('mobile_number', '', -1);
                return response()->json([
                    'message' => 'user exists',
                    'status_code' =>200,
                ], 200);
                return "User exists";
            } else {
                return response()->json([
                    'message' => 'user does not exists',
                    'status_code' =>400,
                ], 400);
            }
        }
        else
        {
            return response()->json([
                'message' => 'Password and Confirm Password field should be same. Please check again and try again.',
                'status_code' =>400,
            ], 400);
        }
            

}


//User new login code from scratch

public function login(Request $request)

    {

        $request->validate([

            'email_or_username' => 'required|string',

            'password' => 'required',

            

        ]);

    $emailOrUsername = $request->email_or_username;
    $key = "dgvcl@2025#Key!!";
    if($request->complaint_source ==2 || $request->complaint_source ==3)
    {

        $password = $request->password;
    }
    else
    {
        $cipherB64 = (string) $request->password;
        $cipherRaw = base64_decode($cipherB64, true);
        if ($cipherRaw === false) {
            return response()->json(['message' => 'Invalid encrypted password (base64)'], 400);
        }

        $password = openssl_decrypt(
            $cipherRaw,
            'AES-128-ECB',   // mode must match
            $key,            // exact same 16-byte key
            OPENSSL_RAW_DATA // PKCS7 is default; don't use ZERO_PADDING
        );

        if ($password === false || $password === '') {
            return response()->json(['message' => 'Invalid encrypted password'], 400);
        }
    }

        $user = User::where('status', 1)
                        ->where(function ($query) use ($emailOrUsername) {
                            $query->where('email', $emailOrUsername)
                                ->orWhere('name', $emailOrUsername);
                        })
                        ->first();


            if (!$user) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }

            // if($user->login_status)
            // {
            //     return response()->json(['message' => 'User already login on another browser/system'],401);
            // }

            if (!Hash::check($password, $user->password)) {
                return response()->json(['message' => 'Invalid credentials'], 401);
            }
//dd($request->captcha);
        Auth::loginUsingId($user->id);
        // session()->regenerate();

        // For Concurrent Login
        // $user->session_id = session()->getId();
        // $user->save();

        // dd($user->session_id, session()->getId());

        //  Add cookies for auto login
        // $minutes = 60 * 24 * 30; // 30 days
        // Cookie::queue('auto_login_user_id', encrypt($user->id), $minutes);
        // Cookie::queue('auto_login_user_name', encrypt($user->name), $minutes);

        // store login_time in session (important for middleware)
        session(['login_time' => now()]);

        $user = Auth::user();
        //$sessionCaptcha = Session::get('captchaAnswer');
        $complaintSource = $request->input('complaint_source'); // Get complaint_source from request
        if($complaintSource != 3)
        {
        if($request->captcha == "")
        {
            return response()->json(['message' => 'Captcha field is required.'], 401);
        }
        else if($request->captcha != Session::get('captchaAnswer'))
        {
            return response()->json(['message' => 'Invalid Captcha!'], 401);
        }
        }
        $token = $user->createToken('auth_token')->plainTextToken;
        // Check if email and mobile are updated
        $emailMobileUpdated = !empty($user->email) && !empty($user->mobile_no);
        $br= $this->getBrowser();
        $user->last_login = Carbon::now();
        $user->ip = $request->ip();
        $user->user_agent = $br['name'];
        $user->login_status = 1;
        $user->save();

        // dd("out");
        return response()->json([

            'message' => 'Login successful',

            'token' => $token,

            'token_type' => 'Bearer',

            'status_code' => 200,

            'user' => $user,

            'email_mobile_updated' => $emailMobileUpdated,

        ]);
        // ->withCookie(cookie('auto_login_user_id', encrypt($user->id), $minutes))
        // ->withCookie(cookie('auto_login_user_name', encrypt($user->name), $minutes));

    }

    protected function authenticated(){
        \Auth::logoutOtherDevices(request('password'));
    }


 

    // User Login

    // public function login(Request $request)

    // {

    //     $validator = Validator::make($request->all(), [

    //         'email' => 'required|string|email',

    //         'password' => 'required',

    //     ]);

    //     //dd($request->all());

 

    //     if ($validator->fails()) {

    //         return response()->json(['errors' => $validator->errors()], 422);

    //     }

 

    //     // Check if the user exists

    //     //$user = User::where('email', $request->email)->first();

       

      

    //     if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {

 

    //         $user=Auth::user();

           

    //         $token = $user->createToken('auth_token')->plainTextToken;

    //        // dd($user);

 

    //         return response()->json(['message' => 'Login successful', 'token' => $token,'status_code' =>200]);

           

    //     }

 

    //     return response()->json(['message' => 'Invalid credentials'], 401);

    // }

   

    

    // Get Authenticated User

    public function user(Request $request)

    {

        if ($request->user()) {

            return response()->json($request->user());

        }

   

        return response()->json(['message' => 'Unauthorized'], 401);

    }

 

    // User Logout

        public function logout(Request $request)

        {  
            $userId = Auth::user()->id??'';
            $br= $this->getBrowser();
            DB::table('users')->where('id', $userId)->update(array('last_login'=>date('d-m-Y H:i:s'),'ip'=>$request->ip(),'user_agent'=>$br['name'],'login_status'=>'0'));
            $request->user()->tokens()->delete();
            // To Prevent Concurrent Login
            // $user->session_id = null; // clear session_id on logout
            // $user->save();
            session()->flush();
            return redirect(
                property_exists($this, 'redirectAfterLogout')
                        ? $this->redirectAfterLogout : '/'
            );
           //return response()->json(['message' => 'Logged out successfully']);

        }
    function getBrowser() {
        $u_agent = $_SERVER['HTTP_USER_AGENT'];
        $bname = 'Unknown';
        $platform = 'Unknown';
        $version= "";

        //First get the platform?
        if (preg_match('/linux/i', $u_agent)) {
            $platform = 'linux';
        }elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
            $platform = 'mac';
        }elseif (preg_match('/windows|win32/i', $u_agent)) {
            $platform = 'windows';
        }

        // Next get the name of the useragent yes seperately and for good reason
        if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)){
            $bname = 'Internet Explorer';
            $ub = "MSIE";
        }elseif(preg_match('/Firefox/i',$u_agent)){
            $bname = 'Mozilla Firefox';
            $ub = "Firefox";
        }elseif(preg_match('/OPR/i',$u_agent)){
            $bname = 'Opera';
            $ub = "Opera";
        }elseif(preg_match('/Chrome/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
            $bname = 'Google Chrome';
            $ub = "Chrome";
        }elseif(preg_match('/Safari/i',$u_agent) && !preg_match('/Edge/i',$u_agent)){
            $bname = 'Apple Safari';
            $ub = "Safari";
        }elseif(preg_match('/Netscape/i',$u_agent)){
            $bname = 'Netscape';
            $ub = "Netscape";
        }elseif(preg_match('/Edge/i',$u_agent)){
            $bname = 'Edge';
            $ub = "Edge";
        }elseif(preg_match('/Trident/i',$u_agent)){
            $bname = 'Internet Explorer';
            $ub = "MSIE";
        }else{
            $bname = 'Mobile App';
            $ub = "Mobile";
        }

        // finally get the correct version number
        $known = array('Version', $ub, 'other');
        $pattern = '#(?<browser>' . join('|', $known) .
        ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
        if (!preg_match_all($pattern, $u_agent, $matches)) {
            // we have no matching number just continue
        }
        // see how many we have
        $i = count($matches['browser']);
        if ($i != 1) {
            //we will have two since we are not using 'other' argument yet
            //see if version is before or after the name
            if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
                $version= $matches['version'][0];
            }else {
                $version= $matches['version'][1]??'Mobile';
            }
        }else {
            $version= $matches['version'][0];
        }

        // check if we have a number
        if ($version==null || $version=="") {$version="?";}

        return array(
            'userAgent' => $u_agent,
            'name'      => $bname,
            'version'   => $version,
            'platform'  => $platform,
            'pattern'    => $pattern
        );
    }
    // protected function authenticated(){
    //     \Auth::logoutOtherDevices(request('password'));
    // }

    public function mobileLogout(Request $request)
    {
        $userId = $request->user_id;
        //  $userId = Auth::user()->id??'';
            $br= $this->getBrowser();
            DB::table('users')->where('id', $userId)->update(array('last_login'=>date('d-m-Y H:i:s'),'ip'=>$request->ip(),'user_agent'=>$br['name'],'login_status'=>'0'));
            // $request->user()->tokens()->delete();
            // session()->flush();
            // return redirect(
            //     property_exists($this, 'redirectAfterLogout')
            //             ? $this->redirectAfterLogout : '/'
            // );
           return response()->json(['success' =>'true' ,'message' => 'Logged out successfully','status_code' =>200]);
    }

  
}