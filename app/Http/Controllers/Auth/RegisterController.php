<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman Register.
     */
    public function index()
    {
        return view('auth.register');
    }

    /**
     * Proses registrasi: validasi, simpan ke DB, redirect ke Login.
     */
    public function store(Request $request)
    {
        // ── Validasi input ──────────────────────────────────────────────
        $request->validate([
            'name'                  => 'required|string|max:255',
            'company'               => 'nullable|string|max:255',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ], [
            'name.required'         => 'Nama lengkap wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah terdaftar. Gunakan email lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 8 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
        ]);

        // ── Simpan ke database ──────────────────────────────────────────
        User::create([
            'name'         => $request->name,
            'company_name' => $request->company,          // nullable
            'email'        => $request->email,
            'password'     => Hash::make($request->password),
            'role'         => 'user',
        ]);

        // ── Flash message + redirect ke Login ───────────────────────────
        return redirect()->route('login')
            ->with('success', 'Registrasi berhasil. Silakan login.');
    }
}