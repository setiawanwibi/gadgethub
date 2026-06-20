<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Ambil semua user yang bukan admin
        $users = User::where('role', 'user')->get();
        return view('admin.users.index', compact('users'));
    }
}
