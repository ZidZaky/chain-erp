<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // 1. Cari user berdasarkan email, termasuk yang sudah di-soft delete
        $user = User::withTrashed()->where('email', $request->email)->first();

        // 2. Cek apakah user ditemukan dan passwordnya cocok
        if ($user && Hash::check($request->password, $user->password)) {

            // 3. Cek apakah user berstatus Non-Aktif (Trashed)
            if ($user->trashed()) {
                return back()->with('error', 'Akun Anda dinonaktifkan. Silakan hubungi Admin.');
            }

            // 4. Jika oke, login-kan user secara manual
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->intended('/dashboard');
        }

        // Jika email tidak ada atau password salah
        return back()->withErrors(['email' => 'Email atau password salah!']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
