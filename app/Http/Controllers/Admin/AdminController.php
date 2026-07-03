<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;
use App\Models\Pengguna;
use App\Models\Periode;
use App\Models\Kuota;

use Illuminate\Support\Facades\Mail;
use App\Mail\SelectionResultMail;

class AdminController extends Controller
{
    /**
     * DASHBOARD: Statistik Utama & Aktivitas Terbaru
     */
    public function index()
    {
        $stats = (object)[
            'total_mahasiswa' => Pengguna::where('role', 'mahasiswa')->count(),
            'total_pendaftar' => Pendaftaran::count(),
            'diterima' => Pendaftaran::where('status', 'diterima')->count(),
            'ditolak' => Pendaftaran::where('status', 'ditolak')->count(),
            'perlu_verifikasi' => Pendaftaran::where('status', 'menunggu_verifikasi')->count(),
            'total_kuota' => Periode::sum('total_kuota'),
            'kuota_terisi' => Periode::sum('kuota_terisi')
        ];

        $pendaftar_terbaru = Pendaftaran::with(['pengguna', 'periode'])
            ->latest()
            ->take(5)
            ->get();

        $periode_aktif = Periode::where('status_aktif', 1)->first();

        return view('admin.dasbor', compact('stats', 'pendaftar_terbaru', 'periode_aktif'));
    }

    /**
     * HALAMAN DATA MAHASISWA
     */
    public function mahasiswa()
    {
        $mahasiswa = Pengguna::with('profil')
            ->where('role', 'mahasiswa')
            ->latest()
            ->paginate(15);
        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function mahasiswaResetPassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:6'
        ]);

        $pengguna = \App\Models\Pengguna::findOrFail($id);
        $pengguna->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password)
        ]);

        return redirect()->back()->with('success', "Kata sandi untuk {$pengguna->nama} berhasil diperbarui.");
    }

    public function mahasiswaHapus($id)
    {
        $m = Pengguna::where('role', 'mahasiswa')->findOrFail($id);
        
        // Hapus pendaftaran terkait
        $m->pendaftaran()->each(function($p) {
            $p->delete();
        });

        // Hapus profil
        if ($m->profil) {
            $m->profil->delete();
        }

        $m->delete();

        return redirect()->back()->with('success', 'Akun mahasiswa dan seluruh datanya berhasil dihapus.');
    }

    public function pendaftaranHapus($id)
    {
        $p = Pendaftaran::findOrFail($id);
        $p->delete();

        return redirect()->back()->with('success', 'Data pendaftaran berhasil dihapus dari sistem.');
    }



    /**
     * HALAMAN PENDAFTARAN
     */
    public function pendaftaran()
    {
        $pendaftaran = Pendaftaran::with(['pengguna', 'periode'])->latest()->paginate(15);
        return view('admin.pendaftaran.index', compact('pendaftaran'));
    }

    /**
     * HALAMAN PENGELOLAAN ADMIN
     */
    public function pengguna()
    {
        $pengguna = Pengguna::whereIn('role', ['super_admin', 'admin'])->get(); 
        return view('admin.pengguna.index', compact('pengguna'));
    }

    public function penggunaSimpan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email',
            'password' => 'required|min:6',
            'role' => 'required|in:super_admin,admin'
        ]);

        Pengguna::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => $request->role,
            'status_aktif' => 1
        ]);

        return redirect()->back()->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function penggunaHapus($id)
    {
        $p = Pengguna::whereIn('role', ['super_admin', 'admin'])->findOrFail($id);
        
        if ($p->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $p->delete();

        return redirect()->back()->with('success', 'Akun petugas berhasil dihapus.');
    }

    /**
     * HALAMAN SELEKSI (Admin Seleksi)
     */
    public function seleksi()
    {
        $pendaftar = Pendaftaran::with(['pengguna', 'periode'])
            ->whereIn('status', ['menunggu_verifikasi', 'diproses'])
            ->latest()
            ->get();

        return view('admin.seleksi.index', compact('pendaftar'));
    }

    /**
     * HALAMAN DETAIL PENDAFTAR & AKSI SELEKSI
     */
    public function seleksiDetail($id)
    {
        $p = Pendaftaran::with(['pengguna.profil', 'periode'])->findOrFail($id);
        return view('admin.seleksi.detail', compact('p'));
    }

    /**
     * PROSES HASIL SELEKSI: Update Status & Kelola Kuota
     */
    public function seleksiProses(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:menunggu_verifikasi,diproses,diterima,ditolak'
        ]);

        $pendaftaran = Pendaftaran::findOrFail($id);
        $oldStatus = $pendaftaran->status;
        $newStatus = $request->status;

        // Logika Pengelolaan Kuota Otomatis
        if ($newStatus == 'diterima' && $oldStatus != 'diterima') {
            // Cek ketersediaan kuota sebelum menerima
            $periode = Periode::find($pendaftaran->periode_id);
            
            if ($periode) {
                if ($periode->kuota_terisi < $periode->total_kuota) {
                    $periode->increment('kuota_terisi');
                } else {
                    return redirect()->back()->with('error', 'Gagal menerima! Kuota untuk periode ini sudah penuh.');
                }
            }
        } 
        // Jika dibatalkan dari diterima ke status lain
        elseif ($oldStatus == 'diterima' && $newStatus != 'diterima') {
            $periode = Periode::find($pendaftaran->periode_id);
            if ($periode && $periode->kuota_terisi > 0) {
                $periode->decrement('kuota_terisi');
            }
        }

        $pendaftaran->status = $newStatus;
        $pendaftaran->catatan = $request->catatan;
        $pendaftaran->save();

        return redirect()->route('admin.seleksi')->with('success', 'Status pendaftaran mahasiswa berhasil diperbarui.');
    }

    /**
     * HALAMAN PERIODE MAGANG
     */
    public function periode()
    {
        $periode = Periode::latest()->get();
        return view('admin.periode.index', compact('periode'));
    }

    public function periodeSimpan(Request $request)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'total_kuota' => 'required|integer|min:0',
        ]);

        $status_aktif = $request->has('status_aktif') ? 1 : 0;

        Periode::create([
            'nama_periode' => $request->nama_periode,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_aktif' => $status_aktif,
            'total_kuota' => $request->total_kuota,
            'kuota_terisi' => 0,
        ]);

        return redirect()->back()->with('success', 'Batch periode magang baru berhasil dibuat.');
    }

    public function periodeUpdate(Request $request, $id)
    {
        $request->validate([
            'nama_periode' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'total_kuota' => 'required|integer|min:0',
        ]);

        $periode = Periode::findOrFail($id);
        $status_aktif = $request->has('status_aktif') ? 1 : 0;

        $periode->update([
            'nama_periode' => $request->nama_periode,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'status_aktif' => $status_aktif,
            'total_kuota' => $request->total_kuota,
        ]);

        return redirect()->back()->with('success', 'Data periode berhasil diperbarui.');
    }

    public function periodeHapus($id)
    {
        $periode = Periode::findOrFail($id);
        
        // Cek apakah sudah ada pendaftaran di periode ini
        if ($periode->pendaftaran()->count() > 0) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus periode yang sudah memiliki pendaftar.');
        }

        $periode->delete();

        return redirect()->back()->with('success', 'Periode berhasil dihapus dari sistem.');
    }

    public function notifikasi()
    {
        $logs = \App\Models\Notifikasi::with('pengguna')->latest()->limit(50)->get();
        $periode = Periode::all();
        return view('admin.notifikasi.index', compact('logs', 'periode'));
    }

    public function notifikasiSimpan(Request $request)
    {
        // Auto-cleanup: Hapus notifikasi yang sudah lebih dari 30 hari agar DB tidak bengkak
        \App\Models\Notifikasi::where('created_at', '<', \Carbon\Carbon::now()->subDays(30))->delete();

        $request->validate([
            'target' => 'required',
            'judul' => 'required|string|max:255',
            'pesan' => 'required|string',
        ]);

        $query = \App\Models\Pengguna::where('role', 'mahasiswa');

        // Logic Filter Target
        if ($request->target === 'all') {
            $mahasiswas = $query->get();
            $targetLabel = "Semua Mahasiswa";
        } elseif (strpos($request->target, 'batch_') === 0) {
            $batchId = str_replace('batch_', '', $request->target);
            $mahasiswas = $query->whereHas('pendaftaran', function($q) use ($batchId) {
                $q->where('periode_id', $batchId);
            })->get();
            $batchName = Periode::find($batchId)->nama_periode ?? 'Batch';
            $targetLabel = "Mahasiswa " . $batchName;
        } else {
            // Filter by Status
            $status = $request->target;
            $mahasiswas = $query->whereHas('pendaftaran', function($q) use ($status) {
                $q->where('status', $status);
            })->get();
            $targetLabel = "Status: " . ucfirst($status);
        }

        if ($mahasiswas->isEmpty()) {
            return redirect()->back()->with('error', "Tidak ada mahasiswa yang ditemukan untuk target: {$targetLabel}.");
        }

        foreach ($mahasiswas as $m) {
            \App\Models\Notifikasi::create([
                'pengguna_id' => $m->id,
                'judul' => $request->judul,
                'pesan' => $request->pesan,
                'sudah_dibaca' => 0
            ]);
        }

        return redirect()->back()->with('success', "Berhasil mengirimkan notifikasi ke {$mahasiswas->count()} mahasiswa ({$targetLabel}).");
    }

    public function notifikasiHapus($id)
    {
        $notif = \App\Models\Notifikasi::findOrFail($id);
        $notif->delete();
        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    public function laporan()
    {
        $total = \App\Models\Pendaftaran::count();
        $diterima = \App\Models\Pendaftaran::where('status', 'diterima')->count();
        $ditolak = \App\Models\Pendaftaran::where('status', 'ditolak')->count();
        $menunggu = \App\Models\Pendaftaran::whereIn('status', ['diajukan', 'menunggu_verifikasi'])->count();

        $periodeStats = Periode::withCount('pendaftaran')->latest()->limit(5)->get();

        return view('admin.laporan.index', compact('total', 'diterima', 'ditolak', 'menunggu', 'periodeStats'));
    }

    public function sop()
    {
        return view('admin.sop');
    }

    public function exportExcel()
    {
        $pendaftaran = Pendaftaran::with(['pengguna.profil', 'periode'])->latest()->get();
        $filename = "rekap-pendaftaran-" . date('Y-m-d') . ".csv";
        
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['No', 'Nama Mahasiswa', 'Institusi', 'Program Studi', 'Periode', 'Status'];

        $callback = function() use($pendaftaran, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($pendaftaran as $key => $p) {
                fputcsv($file, [
                    $key + 1,
                    $p->pengguna->nama,
                    $p->pengguna->profil->kampus ?? '-',
                    $p->pengguna->profil->prodi ?? '-',
                    $p->periode->nama_periode,
                    strtoupper($p->status)
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function exportPdf()
    {
        $pendaftaran = Pendaftaran::with(['pengguna.profil', 'periode'])->latest()->get();
        return view('admin.pendaftaran.print', compact('pendaftaran'));
    }

    public function pengumuman()
    {
        $pengumuman = \App\Models\Pengumuman::latest()->get();
        return view('admin.pengumuman.index', compact('pengumuman'));
    }

    public function pengumumanSimpan(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'kategori' => 'required|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $slug = \Illuminate\Support\Str::slug($request->judul) . '-' . time();
        $gambarPath = null;

        if ($request->hasFile('gambar')) {
            // Pastikan direktori ada
            $destPath = public_path('uploads/pengumuman');
            if (!file_exists($destPath)) {
                mkdir($destPath, 0777, true);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $slug . '.' . $file->getClientOriginalExtension();
            $file->move($destPath, $filename);
            $gambarPath = 'uploads/pengumuman/' . $filename;
        }

        \App\Models\Pengumuman::create([
            'judul' => $request->judul,
            'slug' => $slug,
            'isi' => $request->isi,
            'kategori' => $request->kategori,
            'gambar' => $gambarPath,
            'status_aktif' => 1
        ]);

        return redirect()->back()->with('success', 'Pengumuman baru berhasil dipublikasikan.');
    }

    public function pengumumanUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'isi' => 'required|string',
            'status_aktif' => 'required|boolean'
        ]);

        $p = \App\Models\Pengumuman::findOrFail($id);
        $p->update([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'status_aktif' => $request->status_aktif
        ]);

        return redirect()->back()->with('success', 'Data pengumuman berhasil diperbarui.');
    }

    public function pengumumanHapus($id)
    {
        $p = \App\Models\Pengumuman::findOrFail($id);
        
        // Hapus file gambar asli dari folder jika ada
        if ($p->gambar) {
            $fullPath = public_path($p->gambar);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }

        $p->delete();
        return redirect()->back()->with('success', 'Pengumuman dan file gambar terkait berhasil dihapus permanen.');
    }
}
