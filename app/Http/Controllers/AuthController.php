<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User; 
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 

class AuthController extends Controller
{

    public function showRegister() {

        if(Auth::id() == NULL)
        return view('auth.register');

        else return back();
    }

    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'required|string|max:15',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $customerRole = Role::where('name', 'Customer')->first(); 
        
        if (!$customerRole) {
            return back()->withErrors(['message' => 'Role Customer tidak ditemukan.']);
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role_id' => $customerRole->id,
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function showLogin() {
        if(Auth::id() == NULL)
        return view('auth.login');

        else return back();
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role_id;

            // Redirect berdasarkan ID Role sesuai permintaanmu
            return match($role) {
                1 => redirect()->intended('/admin/dashboard'),
                2 => redirect()->intended('/manager/dashboard'),
                3 => redirect()->intended('/staff/dashboard'),
                4 => redirect()->intended('/customer/dashboard'),
                default => redirect('/'),
            };
        }

        return back()->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('success', 'Kamu telah berhasil logout.');
    }

    
}