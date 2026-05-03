<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\TwitterSocialMedia;
use App\Models\FacebookSocialMedia;
use App\Models\WhatsAppSocialMedia;

class SocialMediaController extends Controller
{
    public function index()
    {
        $twitterdetails = TwitterSocialMedia::latest()->first();
        $facebookdetails = FacebookSocialMedia::latest()->first();
        $whatsappdetails = WhatsAppSocialMedia::latest()->first();
        return view('social_media.social_media',compact('twitterdetails','facebookdetails','whatsappdetails'));
       
    }

    public function getTwitterDetails(Request $request)
    {
         
         $messages = [
            'bearer_token.required' => 'Bearer Token is required.',
            'access_token.required' => 'Access Token is required.',
            'access_token_secret.required' => 'Access Token Secret is required.',
            'api_key.required' => 'Api Key is required.',
            'bearer_token.required' => 'Bearer Token is required.',
            'username.required' => 'Username is required.',
        ];

        $validator = Validator::make($request->all(),[
            'bearer_token' =>'required|string',
            'access_token' =>'required|string',
            'access_token_secret' =>'required|string',
            'api_key' =>'required|string',
            'api_key_secret' =>'required|string',
            'username' =>'required|string',
        ],$messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

        try{
            $twitterDetails = TwitterSocialMedia::create([
                'bearer_token_twitter' => $request->bearer_token,
                'access_token' => $request->access_token,
                'access_token_secret' => $request->access_token_secret,
                'api_key' => $request->api_key,
                'api_key_secret' => $request->api_key_secret,
                'username' => $request->username,
            ]);

             return response()->json([
                'success' => true,
                'message' =>  'Details Submitted Successfully',
                'details' => $twitterDetails,
            ], 201);

        }
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error registering complaint',
                    'error' => $e->getMessage()
                ], 500);
            }
    
    }

    public function getFacebookDetails(Request $request)
    {
         $messages = [
            'app_id.required' => 'App ID is required.',
            'app_secret.required' => 'App Secret is required.',
            'threads_app_id.required' => 'Threads App ID is required.',
            'threads_app_secret.required' => 'Threads App Secret is required.',
        ];

        $validator = Validator::make($request->all(),[
            'app_id' =>'required|string',
            'app_secret' =>'required|string',
            'threads_app_id' =>'required|string',
            'threads_app_secret' =>'required|string',
        ],$messages);

         if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

         try{
            $facebookDetails = FacebookSocialMedia::create([
                'app_id' => $request->app_id,
                'app_secret' => $request->app_secret,
                'threads_app_id' => $request->threads_app_id,
                'threads_app_secret' => $request->threads_app_secret,
            ]);

             return response()->json([
                'success' => true,
                'message' =>  'Details Submitted Successfully',
                'details' => $facebookDetails,
            ], 201);

        }
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error registering complaint',
                    'error' => $e->getMessage()
                ], 500);
            }

    }

    public function getWhatsAppDetails(Request $request)
    {
         $messages = [
            'api_provider.required' => 'Select Api Provider.',
            'phone_no.numeric' => 'Phone number must contain only numbers.',
            'phone_no.digits' => 'Phone number must be exactly 10 digits.',
            'phone_no.required' =>'Phone number field is required',
            'phone_number_id.required' => 'Phone Number Id is required.',
            'business_account_id.required' =>'Business account Id is required',
            'api_key.required' =>'Api Key is required',
        ];

        $validator = Validator::make($request->all(),[
            'phone_number' =>'required|numeric|digits:10',
            'api_provider' =>'required|string',
            'phone_number_id' =>'required|string',
            'business_account_id' =>'required|string',
            'api_key' =>'required|string',
        ],$messages);

         if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first(),
                'errors' => $validator->errors()
            ], 422);
        }

         try{
            $whatsappDetails = WhatsAppSocialMedia::create([
                'api_provider' => $request->api_provider,
                'phone_number' => $request->phone_number,
                'phone_number_id' =>$request->phone_number_id,
                'business_account_id' => $request->business_account_id,
                'api_key' =>$request->api_key
            ]);

             return response()->json([
                'success' => true,
                'message' =>  'Details Submitted Successfully',
                'details' => $whatsappDetails,
            ], 201);

        }
        catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Error registering complaint',
                    'error' => $e->getMessage()
                ], 500);
            }
    }
    
}
