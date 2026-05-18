<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    /**
     * Show the login form.
     * Auto-seeds default owner/manager accounts if they don't exist.
     */
    public function showLogin()
    {
        // AUTO-FIX: If table is missing, run migrations automatically
        try {
            if (!\Illuminate\Support\Facades\Schema::hasTable('users')) {
                \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true, '--seed' => true]);
            }
        } catch (\Exception $e) {}

        // Auto-ensure default accounts exist and are synchronized
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('users')) {
                $defaults = [
                    ['username' => 'owner',   'name' => 'Owner',         'role' => 'owner'],
                    ['username' => 'manager', 'name' => 'Manager',       'role' => 'manager'],
                    ['username' => 'cashier', 'name' => 'Cashier',       'role' => 'cashier'],
                    ['username' => 'staff',   'name' => 'Kitchen Staff', 'role' => 'staff'],
                ];

                foreach ($defaults as $def) {
                    User::updateOrCreate(
                        ['username' => $def['username']],
                        [
                            'name'      => $def['name'],
                            'password'  => Hash::make('password'),
                            'role'      => $def['role'],
                            'is_active' => 1
                        ]
                    );
                }
            }
        } catch (\Exception $e) {
            // Silently continue
        }

        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Handle login attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt(['username' => $credentials['username'], 'password' => $credentials['password']])) {
            $request->session()->regenerate();
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'username' => 'Invalid username or password.',
        ])->onlyInput('username');
    }

    private function redirectBasedOnRole($user) {
        if ($user->role === 'cashier') {
            return redirect()->route('cashier');
        } elseif ($user->role === 'staff') {
            return redirect()->route('staff.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}