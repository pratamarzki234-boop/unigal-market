<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'nim' => 'required|string|max:20|unique:'.User::class,
        'name' => 'required|string|max:255',
        'fakultas' => 'required|string|max:100',
        'semester' => 'required|integer|min:1|max:14',
        'prodi' => 'required|string|max:100',
        'email' => 'required|string|email|max:255|unique:'.User::class,
        'whatsapp' => 'required|string|max:20',
        'telegram' => 'nullable|string|max:50',
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    $user = User::create([
        'nim' => $request->nim,
        'name' => $request->name,
        'fakultas' => $request->fakultas,
        'semester' => $request->semester,
        'prodi' => $request->prodi,
        'email' => $request->email,
        'whatsapp' => $request->whatsapp,
        'telegram' => $request->telegram,
        'role' => 'mahasiswa',
        'status' => 'aktif',
        'password' => Hash::make($request->password),
    ]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}
}
