<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserController extends Controller
{
    // ── List all users (admin only) ──────────────
    public function index() {
        $users = User::orderBy('created_at', 'desc')->get();
        return view('users.index', compact('users'));
    }

    // ── Store new user ───────────────────────────
    public function store(Request $request) {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role'     => 'required|in:admin,user',
        ], [
            'email.unique' => 'Email is already taken.',
            'password.min' => 'Password must be at least 6 characters.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        return back()
            ->with('success', 'User added successfully!')
            ->with('toast_type', 'success');
    }

    // ── Update user ──────────────────────────────
    public function update(Request $request, $id) {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role'  => 'required|in:admin,user',
        ]);

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:6']);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return back()
            ->with('success', 'User updated successfully!')
            ->with('toast_type', 'info');
    }

    // ── Delete user ──────────────────────────────
    public function destroy($id) {
        $user = User::findOrFail($id);

        // Prevent deleting yourself
        if ($user->id === auth()->id()) {
            return back()
                ->with('success', 'You cannot delete your own account!')
                ->with('toast_type', 'delete');
        }

        $user->delete();

        return back()
            ->with('success', 'User deleted successfully!')
            ->with('toast_type', 'delete');
    }
}