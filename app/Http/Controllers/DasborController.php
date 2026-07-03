<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DasborController extends Controller
{
    public function index()
    {
        $pengguna = \App\Models\Pengguna::with(['pendaftaran' => function($q) {
            $q->latest();
        }, 'profil', 'notifikasi' => function($q) {
            $q->latest()->limit(5);
        }])->find(\Illuminate\Support\Facades\Auth::id());
        
        // Cek jika profil belum lengkap
        if (!$pengguna->profil) {
            return redirect()->route('profil.lengkapi')->with('info', 'Mohon lengkapi profil Anda terlebih dahulu.');
        }

        // Pass the real user data
        return view('dasbor.mahasiswa', compact('pengguna'));
    }

    public function profil()
    {
        $pengguna = \App\Models\Pengguna::with(['profil', 'pendaftaran'])
            ->find(\Illuminate\Support\Facades\Auth::id());

        $profil = $pengguna->profil;
        $pendaftaran = $pengguna->pendaftaran->first();

        return view('dasbor.profil', compact('pengguna', 'profil', 'pendaftaran'));
    }

    public function setupProfile()
    {
        $pengguna = \Illuminate\Support\Facades\Auth::user();
        
        $institusi = collect(['UNAIR', 'ITS', 'UNESA', 'UB', 'UM']);

        return view('autentikasi.lengkapi_profil', compact('pengguna', 'institusi'));
    }

    public function storeProfile(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:50',
            'universitas' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'semester' => 'required|integer|min:1|max:14',
            'no_hp' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = [
            'nim' => $request->nim,
            'kampus' => $request->universitas,
            'prodi' => $request->prodi,
            'semester' => $request->semester,
            'no_hp' => $request->no_hp,
        ];

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = time() . '_' . \Illuminate\Support\Facades\Auth::id() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/profil'), $filename);
            $data['foto'] = 'uploads/profil/' . $filename;
        }

        \App\Models\ProfilMahasiswa::updateOrCreate(
            ['pengguna_id' => \Illuminate\Support\Facades\Auth::id()],
            $data
        );

        return redirect()->route('dashboard')->with('success', 'Profil Anda berhasil diperbarui! Sekarang Anda dapat melakukan pengajuan magang.');
    }
}
