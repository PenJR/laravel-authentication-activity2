<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;


class ProfileController extends Controller
{
    public function show()
    {
        $user = User::find(Session::get('user_id'));
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
{
    $user = User::find(Session::get('user_id'));

    // Validate input
    $request->validate([
        'name' => 'required',
        'email' => 'required|email',
        'profile_image' => 'image|nullable|max:2048', // Optional image validation
        'password' => 'nullable|min:6|confirmed', // Password and confirm password
    ]);

    // Handle profile image upload
    if ($request->hasFile('profile_image')) {

    if ($user->profile_image) {
        Storage::disk('public')->delete($user->profile_image);
    }

    $imagePath = $request->file('profile_image')->store('profile_images', 'public');
    $user->profile_image = $imagePath;
}


    // Update user name and email
    $user->name = $request->name;
    $user->email = $request->email;

    // Update password if provided
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return back()->with('success', 'Profile updated successfully');
}

}
