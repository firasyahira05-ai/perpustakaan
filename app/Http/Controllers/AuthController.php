<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function formLogin()
    {
        if (Auth::check()) {
            return redirect()->route('buku.index');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);
        $kredensial = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], ['required' => ':attribute wajib diisi.']);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();
            return redirect()->route('buku.index');
        }

        return back()
            ->withErrors(['username' => 'Username atau password salah. Periksa lagi, atau daftar akun baru.'])
            ->onlyInput('username');
    }

    public function formDaftar()
    {
        if (Auth::check()) {
            return redirect()->route('buku.index');
        }
        return view('auth.daftar');
    }

    public function daftar(Request $request)
    {
        $request->merge(['username' => strtolower(trim((string) $request->input('username')))]);
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'username' => 'required|alpha_dash:ascii|min:3|max:30|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'required'   => ':attribute wajib diisi.',
            'alpha_dash' => 'Username hanya boleh huruf, angka, strip, dan garis bawah.',
            'min'        => ':attribute minimal :min karakter.',
            'unique'     => 'Username sudah dipakai. Coba username lain.',
            'confirmed'  => 'Konfirmasi password tidak sama dengan password.',
        ], [
            'name'     => 'Nama lengkap',
            'username' => 'Username',
            'password' => 'Password',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
        ]);

        // otomatis login setelah daftar
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('buku.index')->with('sukses', 'Akun berhasil dibuat. Selamat datang!');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('sukses', 'Kamu sudah keluar. Sampai jumpa lagi.');
    }
}
