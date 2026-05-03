<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CobrowseSession;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class JitsiController extends Controller
{
    /**
     * 1. Triggered when the Agent clicks "Create Meet Link" from the menu.
     * This creates the record and redirects to the join page.
     */
    public function showMeetingPage()
    {
        // // Generate a unique room ID
        // $roomId = 'dgvcl-' . now()->format('Ymd') . '-' . Str::random(6);
        
        // // Create the session record in the database
        // $session = CobrowseSession::create([
        //     'room_id' => $roomId,
        //     'agent_id' => Auth::id(),
        //     'status' => 'active',
        // ]);

        // Redirect the agent to the actual meeting interface
        return view('jitsi-meeting');
    }

    /**
     * 2. This renders the Blade view with the Jitsi Iframe.
     * Works for both the Agent (authenticated) and Customer (via shared link).
     */
    public function joinSession(Request $request, $roomId)
    {
        // Find the session or fail (404)
        $session = CobrowseSession::where('room_id', $roomId)->firstOrFail();

        // Check if the current user is the agent who created it
        // We use Auth::check() because the Customer might not be logged in
        $isAgent = Auth::check() && Auth::id() === (int) $session->agent_id;

        // Since ENABLE_AUTH=0, we don't need generateJWT(). 
        // We pass null to keep your Blade variables from breaking.
        $token = null; 

        return view('jitsi-meeting', compact('roomId', 'session', 'token', 'isAgent'));
    }

    /**
     * 3. API endpoint to end the session (called via JS fetch in Blade)
     */
    public function updateStatus(Request $request, $id)
    {
        $session = CobrowseSession::findOrFail($id);
        
        $session->update([
            'status'      => $request->status,
            'session_end' => $request->status === 'ended' ? now() : null,
        ]);

        return response()->json(['success' => true]);
    }

    // Removed generateJWT() as it is not needed for your current Jitsi config.
}