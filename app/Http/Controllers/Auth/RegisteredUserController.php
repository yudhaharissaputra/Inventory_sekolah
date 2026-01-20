<?php

namespace App\Http\Controllers\Auth;

use App\Providers\RouteServiceProvider;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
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
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_induk' => 'required|string|max:255',
            'kelas' => 'required|string|max:255',
            'no_telp' => 'required|string|max:255',
            'password' => 'required|string|confirmed|min:6',
        ]);

        $user = User::create([
            'nama' => $request->nama,
            'no_induk' => $request->no_induk,
            'kelas' => $request->kelas,
            'no_telp' => $request->no_telp,
            'password' => $request->password,
        ]);

        Auth::login($user);

        return redirect('/dashboard'); // ← ini yang benar di Laravel 11–12
    }
}
