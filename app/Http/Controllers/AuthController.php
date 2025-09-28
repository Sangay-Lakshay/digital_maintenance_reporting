<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return $this->redirectToRoleBasedDashboard(Auth::user());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    private function redirectToRoleBasedDashboard($user)
    {
        // $user->load('role');
        
        $roleName = $user->role_id;
        
        switch ($roleName) {
            case 'Admin':
                return redirect('/admin/dashboard');
            case 'Property Manager':
                return redirect('/manager/dashboard');
            case 'Contractor':
                return redirect('/contractor/dashboard');
            case 'Tenant':
                return redirect('/tenant/dashboard');
            default:
                return redirect('/dashboard');
        }
    }

    public function showRegister()
    {
        // Dynamically get all roles except Admin
        $roles = Role::where('name', '!=', 'Admin')->get();
        return view('auth.register', compact('roles'));
    }

    public function register(Request $request)
    {
        // Dynamically get role IDs for validation
        $allowedRoleIds = Role::where('name', '!=', 'Admin')->pluck('name')->toArray();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|in:' . implode(',', $allowedRoleIds),
        ], [
            'role_id.in' => 'Please select a valid role.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'status' => 'ACTIVE',
            'role_id' => $request->role_id
        ]);

        Auth::login($user);

        return redirect('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}