<?php 
  
namespace App\Http\Controllers; 
  
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Mail\ForgetPassword;
use Carbon\Carbon;
use DB;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Crypt;
    
class ForgotPasswordController extends Controller
{
      /**
       * Write code on Method
       *
       * @return response()
       */
      public function showForgetPasswordForm()
      {
         return view('auth.forgot_password');
      }
  
      /**
       * Write code on Method
       *
       * @return response()
       */
      public function submitForgetPasswordForm(Request $request)
      {
        // dd(captcha_img('default'));
        $emailEncrypted = $request->email; // base64 format
            $key = 'mySecretKey@1234'; // must match frontend exactly (16 characters)

            $decryptedEmail = openssl_decrypt(
                base64_decode($emailEncrypted), // Decode base64 first
                'AES-128-ECB',                  // Same mode
                $key,                           // Same key
                OPENSSL_RAW_DATA                // Return raw data before decoding
            );
            //dd($decryptedEmail);
            $request->merge([
                        'email' => $decryptedEmail
                    ]);
            // dd($request->all());
            // echo $request->email;

        $messages = [
            'email.required' => 'Please enter your registered email address.',
            'email.email' => 'The email address must be a valid email format.',
            'captcha.required' => 'Captcha is required to verify your request.',
            'captcha.captcha' => 'Captcha verification failed. Please try again.',
        ];
        $validator = Validator::make($request->all(), [
            'email' => 'required|email', // validate email exists in users table
            //'captcha' => 'required|captcha',  // validate captcha input
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);  
        }
        $userEmail = DB::table('users')->where('email', $request->email)->first();
        if (!$userEmail) {
            // Still return success response
            return response()->json([
                'status' => 'success',
                'message' => 'If your email is registered with us, you will receive password reset instructions shortly.'
            ]);
        }
        $userEmailForget = DB::table('password_reset_tokens')->where('email', $request->email)->first();
        if ($userEmailForget) {
            return response()->json([
                'status' => 'success',
                'message' => 'If your email is registered with us, you will receive password reset instructions shortly.'
            ]);
        }
        try {
            $token = Str::random(64);
            // $encryptedEmail = Crypt::encryptString($userEmail->email);
            $MailData = [
                'id' => $userEmail->email ?? 'N/A', // Use real complaint/user id
                'customer_name' => $userEmail->name ?? '', // Adjust if your DB has name
                'token' => $token,
            ];
            //dd($MailData);
            Mail::to($userEmail->email)->send(new ForgetPassword($MailData));
        
            DB::table('email_sms_logs')->insert([
                'email_sms' => 'Forget Password',
                'user_send' => $userEmail->id ?? '',
                'user_to' => $userEmail->email,
                'status' => 1,
                'mode' => 'Email',
                'api_response' => 'success',
            ]);
            
            DB::table('password_reset_tokens')->insert([
                'email' => $request->email,
                'token' => $token,
                'created_at' => Carbon::now()
            ]);
            Log::info('Forget password email sent successfully!', [
                'email' => $userEmail->email
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'If your email is registered with us, you will receive password reset instructions shortly.'
            ]);
        
        } catch (\Exception $e) {
            DB::table('email_sms_logs')->insert([
                'email_sms' => 'Forget Password',
                'user_send' => $userEmail->id ?? '',
                'user_to' => $userEmail->email ?? '',
                'status' => 0,
                'mode' => 'Email',
                'api_response' => $e->getMessage(),
            ]);
            return response()->json([
                'status' => 'error',
                'message' => 'Email not send.'
            ]);
        }
        return back();
        
      }

      /**
       * Write code on Method
       *
       * @return response()
       */
      public function showResetPasswordForm($token) { 
         return view('auth.forgetPasswordLink', ['token' => $token]);
      }
  
      /**
       * Write code on Method
       *
       * @return response()
       */
      public function submitResetPasswordForm(Request $request)
      {
        // Step 1: Decrypt encrypted email and password from request
        $key = 'mySecretKey@1234'; // 16-character key, same as frontend

        $decryptedEmail = openssl_decrypt(
            base64_decode($request->email),
            'AES-128-ECB',
            $key,
            OPENSSL_RAW_DATA
        );

        $decryptedPassword = openssl_decrypt(
            base64_decode($request->password),
            'AES-128-ECB',
            $key,
            OPENSSL_RAW_DATA
        );

        $decryptedPasswordConfirmation = openssl_decrypt(
            base64_decode($request->password_confirmation),
            'AES-128-ECB',
            $key,
            OPENSSL_RAW_DATA
        );

        // Step 2: Replace in request (so Laravel validator gets plain values)
        $request->merge([
            'email' => $decryptedEmail,
            'password' => $decryptedPassword,
            'password_confirmation' => $decryptedPasswordConfirmation,
        ]);

        // dd($request->all());
        $request->validate([
        'email' => 'required|email',
        'password' => 'required|string|min:6|confirmed',
        'password_confirmation' => 'required',
        'captcha' => 'required|captcha',
        ]);  
        $updatePassword = DB::table('password_reset_tokens')
                            ->where([
                            'email' => $request->email, 
                            'token' => $request->token_valit
                            ])
                        ->first();

        if(!$updatePassword){
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid token!.'
            ]);
        }
        $userPassword  = DB::table('users')->where('email', $request->email)->first();
        if ($userPassword) {
            DB::table('users')->where('email', $request->email)
                ->update(['password' => Hash::make($request->password)]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'No account found with this email!.'
            ]);
        }
        DB::table('password_reset_tokens')->where(['email'=> $request->email])->delete();
        return response()->json([
            'status' => 'success',
            'message' => 'Your password has been changed!.'
        ]);
        return redirect()->route('login');
      }
    public function refreshCaptcha()
        { 
            return response()->json(['captcha'=> captcha_img('default')]);
        }
}