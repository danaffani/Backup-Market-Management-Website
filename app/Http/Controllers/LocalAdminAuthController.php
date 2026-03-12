<?php

namespace App\Http\Controllers;

use App\Models\LocalAdmin;
use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LocalAdminAuthController extends Controller
{
    public function showRegistrationForm()
    {
        $cities = Kota::all();
        return view('auth.local_admin_register', ['cities' => $cities]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:local_admin',
            'password' => 'required|string|min:8|confirmed',
            'id_kota' => 'required|exists:kota,id',
        ]);

        $localAdmin = LocalAdmin::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'id_kota' => $request->id_kota,
        ]);

        Auth::guard('local_admin')->login($localAdmin);

        return redirect()->intended('local_admin_dashboard');
    }

    public function showLoginForm()
    {
        return view('auth.local_admin_login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('local_admin')->attempt($request->only('email', 'password'))) {
            $request->session()->regenerate();

            return redirect()->intended('local_admin_dashboard');
        }

        session()->flash('error', 'Credentials don\'t match!');
        return redirect()->route('local_admin.login');
    }

    public function logout(Request $request)
    {
        Auth::guard('local_admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
