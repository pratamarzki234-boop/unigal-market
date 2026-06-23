<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'mahasiswa')->withCount('jasa')->get();
        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus(User $user)
    {
        $user->status = $user->status === 'aktif' ? 'nonaktif' : 'aktif';
        $user->save();
        return back()->with('success', 'Status user berhasil diubah.');
    }
}