<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use App\Models\WeddingInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WeddingInvitationController extends BaseController
{
    // Get all invitations
    public function index()
    {
        $invitations = WeddingInvitation::latest()->get();
        return response()->json($invitations);
    }

    // Create new invitation
    public function store(Request $request)
    {
        // Validate input data
        $request->validate([
            'bride_name' => 'required|string|max:255',
            'groom_name' => 'required|string|max:255',
            'wedding_date' => 'required|date',
            'wedding_time' => 'nullable',
            'venue_address' => 'nullable|string',
            'map_link' => 'nullable|url'
        ]);

        // Save to database
        $invitation = WeddingInvitation::create([
            'token' => Str::random(64), //Generate random token for public link 
            'bride_name' => $request->bride_name,
            'groom_name' => $request->groom_name,
            'wedding_date' => $request->wedding_date,
            'wedding_time' => $request->wedding_time,
            'venue_address' => $request->venue_address,
            'map_link' => $request->map_link,
        ]);

        return response()->json([
            'message' => 'Invitation created successfully',
            'invitation' => $invitation,
            'public_link' => url('/invite/' . $invitation->token)
        ], 201);
    }

    // Get single invitation by ID
    public function show($id)
    {
        $invitation = WeddingInvitation::findOrFail($id);
        return response()->json($invitation);
    }

    // Update invitation
    public function update(Request $request, $id)
    {
        $invitation = WeddingInvitation::findOrFail($id);
        
        $request->validate([
            'bride_name' => 'required|string|max:255',
            'groom_name' => 'required|string|max:255',
            'wedding_date' => 'required|date',
            'wedding_time' => 'nullable',
            'venue_address' => 'nullable|string',
            'map_link' => 'nullable|url'
        ]);

        $invitation->update($request->all());

        return response()->json([
            'message' => 'Invitation updated successfully',
            'invitation' => $invitation
        ]);
    }

    // Delete invitation
    public function destroy($id)
    {
        $invitation = WeddingInvitation::findOrFail($id);
        $invitation->delete();

        return response()->json(['message' => 'Invitation deleted successfully']);
    }

    // Public view invitation by token
    public function publicInvitation($token)
    {
        $invitation = WeddingInvitation::where('token', $token)->firstOrFail();
        return response()->json($invitation);
    }
}