<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function edit()
    {
        return view('profil.edit');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'      => 'required|string|max:255',
            'whatsapp'  => 'nullable|string',
            'telegram'  => 'nullable|string',
            'bio'       => 'nullable|string',
            'password'  => 'nullable|min:8|confirmed',
        ]);

        $user->update([
            'name'     => $request->name,
            'whatsapp' => $request->whatsapp,
            'telegram' => $request->telegram,
            'bio'      => $request->bio,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}