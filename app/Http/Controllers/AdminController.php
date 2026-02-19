<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Todo;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::all();
        $todos = Todo::with('user')->latest()->get();

        return view('admin.dashboard', compact('users', 'todos'));
    }
}
