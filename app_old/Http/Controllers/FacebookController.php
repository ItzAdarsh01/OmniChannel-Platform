<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class FacebookController extends Controller
{
    public function verifyWebhook(Request $request)
    {
        // dd("hiii");
        //dd($request->all());
        $verify_token = env('FB_VERIFY_TOKEN');
        //dd($verify_token);

        if ($request->get('hub_verify_token') === $verify_token) {
            return $request->get('hub_challenge');
        }

        return response('Invalid verification token', 403);
    }

    public function receiveMessage(Request $request)
    {

        $data = $request->all();
        Log::info('Facebook Message Received:', $data);

        if (!empty($data['entry'])) {
            foreach ($data['entry'] as $entry) {
                if (!empty($entry['messaging'])) {
                    foreach ($entry['messaging'] as $messageEvent) {
                        $senderId = $messageEvent['sender']['id'] ?? null;
                        $messageText = $messageEvent['message']['text'] ?? null;
                        $timestamp = $messageEvent['timestamp'] ?? time();

                        if ($senderId && $messageText) {
                            DB::table('facebook_messages')->insert([
                                'sender_id' => $senderId,
                                'message' => $messageText,
                                'message_time' => date('Y-m-d H:i:s', $timestamp / 1000),
                                'created_at' => now(),
                                'updated_at' => now(),
                            ]);
                        }
                    }
                }
            }
        }

        return response('EVENT_RECEIVED', 200);
    }


    public function listMessages()
    {
        $messages = DB::table('facebook_messages')->orderBy('message_time', 'desc')->paginate(10);
        return view('omni_channel.facebook', compact('messages'));
    }

    public function sendReply(Request $request)
    {
        $request->validate([
            'message_id' => 'required|integer',
            'sender_id' => 'required|string',
            'reply_text' => 'required|string',
        ]);

        $message = DB::table('facebook_messages')->find($request->message_id);

        if (!$message) {
            return response()->json(['error' => 'Message not found'], 404);
        }

        // $response = Http::post('https://graph.facebook.com/v19.0/me/messages', [
        //     'recipient' => [ 'id' => $request->sender_id ],
        //     'message' => [ 'text' => $request->reply_text ],
        //     'messaging_type' => 'RESPONSE',
        // ])->withToken(env('FB_PAGE_TOKEN'));

        // if ($response->successful()) {
        //     DB::table('fb_messages')->where('id', $message->id)->update([
        //         'is_reply' => true,
        //         'reply_text' => $request->reply_text,
        //         'updated_at' => now()
        //     ]);

        //     return response()->json(['success' => true]);
        // }

        // return response()->json(['error' => 'Failed to send message'], 500);

        try{
            DB::table('facebook_messages')->where('id', $message->id)->update([
                'is_reply' => true,
                'reply_text' => $request->reply_text,
                'updated_at' => now()
            ]);

            return response()->json(['success' => true]);

        }

        catch(\Exception $e){
            return response()->json(['error' => 'Failed to send message'], 500);
        }
    }

}
