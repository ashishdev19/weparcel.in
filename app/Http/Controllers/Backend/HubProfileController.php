<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HubProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $user->load(['hub', 'upload']); // Eager load both hub and upload relationships
        
        if (!$user->hub) {
            // If user doesn't have a hub, create one with default values
            $hub = \App\Models\Backend\Hub::create([
                'user_id' => $user->id,
                'company_name' => $user->name . "'s Hub",
                'phone' => $user->phone,
                'owner_name' => $user->name,
                'email' => $user->email,
                'address' => $user->address,
                'status' => 1 // Active status
            ]);
            $user->hub_id = $hub->id;
            $user->save();
            $user->load('hub'); // Reload the hub relationship
        }
        
        return view('backend.hub_profile.index', compact('user'));
    }

    public function edit()
    {
        return view('backend.hub_profile.update');
    }

    public function update(Request $request)
    {
        // Handle profile update logic here
        // ...
        return redirect()->route('hub-panel.profile.index')->with('success', 'Profile updated successfully.');
    }

    public function changePassword()
    {
        return view('backend.hub_profile.change_password');
    }

    public function updatePassword(Request $request)
    {
        // Handle password update logic here
        // ...
        return redirect()->route('hub-panel.profile.index')->with('success', 'Password updated successfully.');
    }
} 