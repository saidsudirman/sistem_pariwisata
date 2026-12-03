<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login Admin.
     */
    public function adminLogin()
    {
        return view('admin.login');
    }

    /**
     * Menampilkan halaman login Wisatawan.
     */
    public function wisatawanLogin()
    {
        return view('wisatawan.login');
    }

    /**
     * Memproses login Admin dan Wisatawan.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'role' => ['required', 'in:admin,wisatawan'],
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
        ];

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            if (Auth::user()->role === 'admin') {
                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Selamat datang, Admin!');
            }

            return redirect()
                ->route('wisatawan.dashboard')
                ->with('success', 'Selamat datang di Sistem Informasi Pariwisata!');
        }

        return back()
            ->withErrors([
                'email' => 'Email, password, atau jenis akun tidak sesuai.',
            ])
            ->onlyInput('email');
    }

    /**
     * Menampilkan halaman registrasi Wisatawan.
     */
    public function register()
    {
        return view('wisatawan.register');
    }

    /**
     * Memproses registrasi akun Wisatawan.
     */
 
/**
 * Memproses registrasi akun Wisatawan.
 */
public function storeRegister(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'confirmed', Password::min(8)],
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'wisatawan',
    ]);

    return redirect()
        ->route('login.wisatawan')
        ->with('success', 'Registrasi berhasil! Silakan login menggunakan akun Anda.');
}

    /**
     * Memproses logout pengguna.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('home')
            ->with('success', 'Anda berhasil logout.');
    }
}
