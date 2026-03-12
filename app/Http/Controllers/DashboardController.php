<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index');

    }

    public function landing() 
    {
        if (Auth::guard('local_admin')->check()) {
            return redirect()->route('local_admin.dashboard');
        } else if (Auth::check()) {
            return redirect()->route('dashboard');
        } else {
            return view('landing');
        }
    }
}
