<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // ── Show Profile ─────────────────────────────
    public function show() {
        return view('profile.index', ['user' => Auth::user()]);
    }

    // ── Update Info ──────────────────────────────
    public function update(Request $request) {
        $user = Auth::user();

        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,' . $user->id,
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'gender'  => 'nullable|in:Male,Female,Other',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'gender'  => $request->gender,
        ]);

        return back()
            ->with('success', 'Profile updated successfully!')
            ->with('toast_type', 'success');
    }

    // ── Update Password ──────────────────────────
    public function updatePassword(Request $request) {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'password.confirmed' => 'New passwords do not match.',
            'password.min'       => 'Password must be at least 6 characters.',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);

        return back()
            ->with('success', 'Password changed successfully!')
            ->with('toast_type', 'success');
    }

    // ── Upload Avatar ────────────────────────────
    public function uploadAvatar(Request $request) {
        $request->validate([
            'avatar' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'avatar.image'  => 'File must be an image.',
            'avatar.mimes'  => 'Only JPG, PNG, or WEBP allowed.',
            'avatar.max'    => 'Image must be under 2MB.',
        ]);

        $user = Auth::user();

        // Delete old avatar if exists
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->update(['avatar' => $path]);

        return back()
            ->with('success', 'Profile picture updated!')
            ->with('toast_type', 'success');
    }
}