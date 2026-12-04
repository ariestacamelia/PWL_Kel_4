<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showMasuk() { return view('auth.Masuk'); }

    public function Masuk(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($cred + ['is_active' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();
            // Pembeli langsung ke katalog; admin/kasir ke dashboard masing-masing.
            return redirect()->intended(Auth::user()->isPembeli() ? route('catalog.index') : route('dashboard'));
        }

        return back()->withErrors(['email' => 'Email/password salah atau akun dinonaktifkan.'])->onlyInput('email');
    }

    public function Keluar(Request $request)
    {
        Auth::Keluar();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('Masuk')->with('success', 'Anda berhasil Keluar.');
    }

    public function showRegister() { return view('auth.register'); }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create($data + ['role' => 'pembeli']);
        Auth::Masuk($user);

        return redirect()->route('catalog.index')->with('success', 'Daftar berhasil, selamat datang!');
    }
}
