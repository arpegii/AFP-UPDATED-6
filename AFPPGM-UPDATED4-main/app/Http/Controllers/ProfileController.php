<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Show the profile page
     */
    public function show()
    {
        $user = Auth::user();
        return view('profile', compact('user'));
    }

    /**
     * Update personal info and profile picture
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate inputs
        $validated = $request->validate([
            'name'            => 'required|string|max:255',
            'phone_number'    => 'nullable|string|max:20',
            'birthdate'       => 'nullable|date',
            'address'         => 'nullable|string|max:500',
            'city'            => 'nullable|string|max:100',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Update text fields only
        $updateData = $validated;
        unset($updateData['profile_picture']);
        $user->update($updateData);

        // Handle profile picture upload
        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');

            // Delete old picture if exists
            if ($user->profile_picture && Storage::disk('public')->exists($user->profile_picture)) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Store new picture
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile_pictures', $filename, 'public');

            $user->profile_picture = $path;
            $user->save();
        }

        return redirect()->route('profile.show')->with('success', 'Profile updated successfully!');
    }
}
