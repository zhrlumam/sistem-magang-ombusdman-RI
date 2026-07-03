<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    public function index()
    {
        session()->forget('temp_files');
        $periodes = \App\Models\Periode::where('status_aktif', true)->latest()->get();
        
        // Cek apakah mahasiswa sudah punya pengajuan aktif
        $pendaftaranAktif = \App\Models\Pendaftaran::where('pengguna_id', Auth::id())
            ->whereIn('status', ['menunggu_verifikasi', 'diproses', 'diterima'])
            ->first();

        return view('pendaftaran.index', compact('periodes', 'pendaftaranAktif'));
    }

    /**
     * Tampilkan form pendaftaran untuk periode tertentu
     */
    public function create($periode_id)
    {
        session()->forget('temp_files');
        $periode = \App\Models\Periode::findOrFail($periode_id);
        $pengguna = Auth::user();
        
        // Eager load profil
        $pengguna->load('profil');

        // Cek profil
        if (!$pengguna->profil) {
            return redirect()->route('profil.lengkapi')->with('error', 'Silakan lengkapi profil Anda sebelum melakukan pengajuan magang.');
        }

        // Cek apakah mahasiswa sudah memiliki pengajuan aktif
        $pendaftaranAktif = \App\Models\Pendaftaran::where('pengguna_id', Auth::id())
            ->whereIn('status', ['menunggu_verifikasi', 'diproses', 'diterima'])
            ->exists();

        if ($pendaftaranAktif) {
            return redirect()->route('pendaftaran.index')
                ->with('error', 'Anda masih memiliki pengajuan magang yang sedang aktif. Tunggu hasil keputusan dari Admin sebelum mendaftar kembali.');
        }

        return view('pendaftaran.form', compact('periode', 'pengguna'));
    }

    /**
     * Simpan pengajuan pendaftaran baru
     */
    public function store(Request $request)
    {
        // Cek pengajuan aktif (double security)
        $pendaftaranAktif = \App\Models\Pendaftaran::where('pengguna_id', Auth::id())
            ->whereIn('status', ['menunggu_verifikasi', 'diproses', 'diterima'])
            ->exists();

        if ($pendaftaranAktif) {
            return redirect()->route('pendaftaran.status')
                ->with('error', 'Anda sudah memiliki pengajuan magang yang aktif.');
        }

        // Ambil data file sementara dari session jika ada
        $storedFiles = session('temp_files', []);

        // Aturan validasi dinamis: Jika sudah ada file di session, tidak wajib upload lagi
        $request->validate([
            'periode_id' => 'required|exists:periode,id',
            'tanggal_mulai' => 'required|date|after_or_equal:today',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'surat_pengantar' => $storedFiles['surat_pengantar'] ?? false ? 'nullable|file|mimes:pdf|max:5120' : 'required|file|mimes:pdf|max:5120',
            'proposal_magang' => $storedFiles['proposal_magang'] ?? false ? 'nullable|file|mimes:pdf|max:5120' : 'required|file|mimes:pdf|max:5120',
            'cv' => $storedFiles['cv'] ?? false ? 'nullable|file|mimes:pdf|max:5120' : 'required|file|mimes:pdf|max:5120',
            'khs_terakhir' => $storedFiles['khs_terakhir'] ?? false ? 'nullable|file|mimes:pdf|max:5120' : 'required|file|mimes:pdf|max:5120',
        ], [
            'required' => ':attribute wajib diisi atau diunggah.',
            'date' => ':attribute harus berupa format tanggal yang valid.',
            'after_or_equal' => 'Tanggal mulai magang paling cepat adalah hari ini.',
            'after' => 'Tanggal selesai magang harus setelah tanggal mulai.',
            'file' => ':attribute harus berupa file yang valid.',
            'mimes' => ':attribute harus berformat PDF.',
            'max' => 'Ukuran :attribute maksimal adalah 5MB.',
        ], [
            'tanggal_mulai' => 'Tanggal Mulai',
            'tanggal_selesai' => 'Tanggal Selesai',
            'surat_pengantar' => 'Surat Pengantar',
            'proposal_magang' => 'Proposal Magang',
            'cv' => 'CV',
            'khs_terakhir' => 'KHS Terakhir',
        ]);

        try {
            $periode = \App\Models\Periode::findOrFail($request->periode_id);

            $data = [
                'pengguna_id' => Auth::id(),
                'periode_id' => $periode->id,
                'tanggal_mulai' => $request->tanggal_mulai,
                'tanggal_selesai' => $request->tanggal_selesai,
                'status' => 'menunggu_verifikasi',
            ];

            // Proses File
            $documents = ['surat_pengantar', 'proposal_magang', 'cv', 'khs_terakhir'];
            foreach ($documents as $doc) {
                if ($request->hasFile($doc)) {
                    // Jika ada upload baru, simpan yang baru
                    $path = $request->file($doc)->store('pendaftaran/' . Auth::id(), 'public');
                    $data[$doc] = $path;
                } elseif (isset($storedFiles[$doc])) {
                    // Jika tidak ada upload baru tapi ada di session, gunakan yang lama
                    $data[$doc] = $storedFiles[$doc];
                }
            }

            \App\Models\Pendaftaran::create($data);

            // Hapus session file sementara
            session()->forget('temp_files');

            // Bersihkan file temp dari disk jika ada
            if (!empty($storedFiles)) {
                foreach ($storedFiles as $tempPath) {
                    Storage::disk('public')->deleteDirectory('temp/' . Auth::id());
                    break; // cukup hapus folder sekali
                }
            }

            return redirect()->route('pendaftaran.status')->with('success', 'Pendaftaran Anda berhasil dikirim! Tim Admin akan memverifikasi dokumen Anda dalam maksimal 14 hari kerja.');
            
        } catch (\Exception $e) {
            // Simpan file yang berhasil diupload ke session sementara jika terjadi error (misal error tanggal)
            $newTempFiles = $storedFiles;
            foreach (['surat_pengantar', 'proposal_magang', 'cv', 'khs_terakhir'] as $doc) {
                if ($request->hasFile($doc) && $request->file($doc)->isValid()) {
                    $newTempFiles[$doc] = $request->file($doc)->store('temp/' . Auth::id(), 'public');
                }
            }
            session(['temp_files' => $newTempFiles]);

            return redirect()->back()
                ->withInput()
                ->withErrors(['exception' => 'Gagal menyimpan pendaftaran: ' . $e->getMessage()]);
        }
    }

    public function statusPendaftaran()
    {
        $pendaftaran = \App\Models\Pendaftaran::with('periode')
            ->where('pengguna_id', Auth::id())
            ->latest()
            ->first();

        return view('pendaftaran.status', compact('pendaftaran'));
    }

    /**
     * Tarik (batalkan) pengajuan yang masih menunggu verifikasi
     */
    public function tarik($id)
    {
        $pendaftaran = \App\Models\Pendaftaran::where('pengguna_id', Auth::id())
            ->where('id', $id)
            ->firstOrFail();

        // Hanya boleh dibatalkan jika masih menunggu verifikasi
        if ($pendaftaran->status !== 'menunggu_verifikasi') {
            return redirect()->route('pendaftaran.status')
                ->with('error', 'Pengajuan tidak dapat dibatalkan karena sudah dalam proses verifikasi lanjutan.');
        }

        // Hapus file dokumen dari storage
        $docs = ['surat_pengantar', 'proposal_magang', 'cv', 'khs_terakhir'];
        foreach ($docs as $doc) {
            if ($pendaftaran->$doc) {
                Storage::disk('public')->delete($pendaftaran->$doc);
            }
        }

        // Hapus record pendaftaran
        $pendaftaran->delete();

        return redirect()->route('pendaftaran.index')
            ->with('success', 'Pengajuan magang Anda berhasil dibatalkan. Anda kini dapat mendaftar kembali ke periode lain.');
    }
}
