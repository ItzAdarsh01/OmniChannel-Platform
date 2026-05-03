<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Services\SmsService;
use Illuminate\Support\Facades\Log;
use DB;


class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('profile.updateprofile', compact('user'));
    }
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            // 'email' => 'required|email|unique:users,email,' . $user->id,
            'email' => 'required|email',
            'mobile_no' => ['required', 'digits:10'],
            'vehicle_no' => ['nullable', 'regex:/^[A-Z]{2}[0-9]{2}[A-Z]{1,2}[0-9]{4}$/'],
        ],[
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            // 'email.unique' => 'This email is already taken.',
            'mobile_no.required' => 'Mobile number is required.',
            'mobile_no.digits' => 'Mobile number must be exactly 10 digits.',
            'vehicle_no.regex' => 'Vehicle number must be like AB32AB1234.',
        ]);


        $updateData = [
            'email' => $request->input('email'),
            'mobile_no' => $request->input('mobile_no'),
            'vehicle_no' => $request->input('vehicle_no'),
        ];

    $user->update($updateData);
        return response()->json([
            'message' => 'Profile updated successfully',
        ]);
    }

    public function changePasswordBlade(Request $request)
    {
        $user = Auth::user();
        return view('profile.changepassword', compact('user'));
    }

    public function changePassword(Request $request)
    {
        
        $user = Auth::user();

        $request->validate([
            'old_password' => 'required|string',
            'password' => 'required|string|min:6',
        ],[
            'old_password.required' => 'Old password is required.',
            'password.required' => 'New password is required.',
            'password.min' => 'New password must be at least 6 characters.',
        ]);

        if (!Hash::check($request->old_password, $user->password)) {
            return response()->json([
                'errors' => ['old_password' => ['Old password does not match']],
            ], 422);
        }

        if(Hash::check($request->password, $user->password))
        {
            return response()->json([
                'errors' => ['same_password' => ['New password is same as previous password. It must be different']],
            ],422);
        }

        // Update new password
        $user->update([
            'password' => Hash::make($request->password),
            'password_changed_at' => now(), // Update timestamp
        ]);



        // Update new password
        // $user->password = Hash::make($request->password);
        // Force logout from other sessions

        // $user->setRememberToken(Str::random(60));
        // $user->save();

         // Logout other devices
        // Auth::logoutOtherDevices($request->password);

        return response()->json([
            'message' => 'Password updated successfully',
        ]);

    }

     public function sendEmailCode(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $code = rand(100000, 999999);
        $email = $request->email;
        $userId = auth()->id(); 

        // Store code in cache for 10 mins keyed by email
        Cache::put("email_verification_{$userId}_{$email}", $code, now()->addMinutes(10)); //{$userId} if two users share same email-id

        // Start time
        $start = microtime(true);
        // Send email (implement your email sending here)
        Mail::raw("Your email verification code is: $code", function ($message) use ($email) {
            $message->to($email)
                    ->subject('Email Verification Code');
        });

        // End time
        $end = microtime(true);
        $timeTaken = round(($end - $start), 3); // seconds

        // Log the time taken
        Log::info("Email send time: {$timeTaken} seconds");

        return response()->json(['success' => true]);
    }

    // Verify email code
    public function verifyEmailCode(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|digits:6',
        ]);

        $userId = auth()->id();
        $cacheKey = "email_verification_{$userId}_{$request->email}";
        $cachedCode = Cache::get($cacheKey);

        if ($cachedCode && $cachedCode == $request->code) {
            $updateData = ['email' => $request->email ];
            $user->update($updateData);
            Cache::forget('email_verification_'.$request->email);
            return response()->json(['verified' => true]);
        }

        return response()->json(['verified' => false], 422);
    }

    // Send SMS verification code
    public function sendSmsCode(Request $request)
    {
        $validator = \Validator::make($request->all(), [
        'mobile_no' => ['required', 'regex:/^[6-9]\d{9}$/'],
    ], [
        'mobile_no.required' => 'Mobile number is required.',
        'mobile_no.regex' => 'Please enter a valid 10-digit Indian mobile number starting with 6-9.',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first('mobile_no'),
        ], 422);
    }


        $code = rand(100000, 999999);
        $mobile = $request->mobile_no;

        Cache::put('sms_verification_'.$mobile, $code, now()->addMinutes(10));

        $message = 'Your One Time Password for mobile number verification is '.$code.'-DGVCL';
        // $message = 'Your login OTP is '.$code.' . Kindly do not share this OTP with anyone for security reasons. -DGVCL';
        $templateId = '1207161735399963736';
        $mesageText = 'OTP';
        $result = SmsService::sendPinnacleSms($mobile, $message,$mesageText,null,$templateId);

        \Log::info("Send SMS code $code to $mobile");

        return response()->json(['success' => true]);
    }

    // Verify SMS code
    public function verifySmsCode(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'mobile_no' => 'required|digits:10',
            'code' => 'required|digits:6',
        ]);

        $cachedCode = Cache::get('sms_verification_'.$request->mobile_no);

        if ($cachedCode && $cachedCode == $request->code) {
            $updateData = ['mobile_no' => $request->mobile_no ];
            $user->update($updateData);
            Cache::forget('sms_verification_'.$request->mobile_no);
            return response()->json(['verified' => true]);
        }

        return response()->json(['verified' => false], 422);
    }

}
