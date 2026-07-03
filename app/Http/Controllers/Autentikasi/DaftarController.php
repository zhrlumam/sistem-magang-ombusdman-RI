<?php

namespace App\Http\Controllers\Autentikasi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Pengguna;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class DaftarController extends Controller
{
    public function showRegistrationForm()
    {
        return view('autentikasi.daftar');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:pengguna',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Alamat email ini sudah terdaftar.',
            'password.min' => 'Password minimal harus 8 karakter.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
            'status_aktif' => true,
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return redirect()->route('profil.lengkapi')->with('success', 'Akun berhasil dibuat! Silakan lengkapi profil Anda untuk melanjutkan.');
    }
}
