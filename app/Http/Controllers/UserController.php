<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username|max:255',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,cashier,staff',
        ]);

        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = true;

        User::create($data);
        return back()->with('success', 'User created successfully!');
    }

    public function toggleStatus(User $user)
    {
        if ($user->user_id === auth()->id()) {
            return back()->with('error', 'You cannot deactivate yourself!');
        }

        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'User status updated!');
    }

    public function destroy(User $user)
    {
        if ($user->user_id === auth()->id()) {
            return back()->with('error', 'You cannot delete yourself!');
        }
        
        $user->delete();
        return back()->with('success', 'User deleted successfully!');
    }
}
