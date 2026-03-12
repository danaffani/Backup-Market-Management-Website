<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        $headers = ['ID', 'Name', 'Email', 'Actions'];
        $data = [];

        foreach ($users as $user) {
            $data[] = [
                $user->id,
                $user->name,
                $user->email,
                // Add action buttons or links as needed
            ];
        }

        return view('dashboard.konfigurasi.index', compact('headers', 'data'));
    }
}
