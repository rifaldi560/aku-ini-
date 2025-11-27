<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Menampilkan daftar semua pelanggan (User).
     * Rute: GET /admin/users
     */
    public function index()
    {
        // Ambil semua user yang role-nya adalah 0 (Pelanggan)
        $users = User::where('role', 0)->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.users.index', compact('users'));
    }
}
