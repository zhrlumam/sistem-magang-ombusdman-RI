<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Periode;
use App\Models\Kuota;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class BerandaController extends Controller
{
    /**
     * Halaman Beranda
     */
    public function index()
    {
        // 1. Ambil Periode Aktif & Hitung Kuota Real-time
        $periodeAktif = Periode::where('status_aktif', true)->get()->map(function($p) {
            $total_kuota = $p->total_kuota;
            $total_terisi = $p->pendaftaran()->where('status', 'diterima')->count();
            $sisa_kuota = $total_kuota - $total_terisi;
            $persen_terisi = ($total_kuota > 0) ? round(($total_terisi / $total_kuota) * 100, 1) : 0;

            return (object)[
                'id' => $p->id,
                'nama' => $p->nama_periode,
                'status' => 'buka',
                'akhir_pendaftaran' => $p->tanggal_selesai,
                'total_kuota' => $total_kuota,
                'total_terisi' => $total_terisi,
                'sisa_kuota' => $sisa_kuota,
                'persen_terisi' => $persen_terisi,
            ];
        });

        // 2. Ambil Pengumuman Terbaru dari Database (Link otomatis dari judul)
        $pengumuman = Pengumuman::where('status_aktif', true)
                        ->orderBy('created_at', 'desc')
                        ->take(5)
                        ->get()
                        ->map(function($p) {
                            return (object)[
                                'slug' => Str::slug($p->judul), // Generate on the fly
                                'judul' => $p->judul,
                                'tanggal' => $p->created_at->translatedFormat('d F Y'),
                                'gambar' => $p->gambar
                            ];
                        });

        // Jika kosong, beri pesan default
        if($pengumuman->isEmpty()) {
            $pengumuman = collect([(object)['judul' => 'Belum ada pengumuman terbaru.', 'tanggal' => '-']]);
        }

        $keunggulan = collect([
            (object)['judul' => 'Sistem Terpadu', 'deskripsi' => 'Pendaftaran online yang memudahkan mahasiswa dari mana saja.', 'icon' => 'fa-laptop-code'],
            (object)['judul' => 'Seleksi Profesional', 'deskripsi' => 'Proses seleksi transparan dan terukur bagi semua pendaftar.', 'icon' => 'fa-user-check'],
            (object)['judul' => 'Pengalaman Nyata', 'deskripsi' => 'Terlibat langsung dalam pengawasan pelayanan publik di Jatim.', 'icon' => 'fa-briefcase'],
            (object)['judul' => 'Sertifikat Resmi', 'deskripsi' => 'Mendapatkan pengakuan resmi untuk portofolio profesional Anda.', 'icon' => 'fa-file-shield'],
        ]);

        $jumlahAlumni = 500;
        $jumlahPendaftarAktif = Pendaftaran::count();

        // 3. Data FAQ untuk Beranda (Versi Ringkas)
        $faqs = collect([
            (object)[
                'pertanyaan' => 'Apakah program magang ini dipungut biaya?',
                'jawaban' => 'Tidak. Seluruh proses pendaftaran hingga pelaksanaan magang di Ombudsman RI Jawa Timur tidak dipungut biaya apapun (Gratis).'
            ],
            (object)[
                'pertanyaan' => 'Berapa lama durasi magang di Ombudsman?',
                'jawaban' => 'Durasi magang umumnya berkisar antara 1 hingga 3 bulan, menyesuaikan dengan kebijakan kurikulum kampus pendaftar.'
            ],
            (object)[
                'pertanyaan' => 'Apakah saya akan mendapatkan sertifikat?',
                'jawaban' => 'Ya. Peserta yang telah menyelesaikan program magang akan mendapatkan Sertifikat Resmi dari Ombudsman RI.'
            ],
            (object)[
                'pertanyaan' => 'Bagaimana sistem kerja magang (WFH atau WFO)?',
                'jawaban' => 'Sistem kerja saat ini adalah Work From Office (WFO) atau hadir langsung di kantor Ombudsman RI Jatim.'
            ],
            (object)[
                'pertanyaan' => 'Kapan saya akan menerima hasil seleksi?',
                'jawaban' => 'Hasil seleksi akan diumumkan melalui dashboard akun Anda maksimal 14 hari kerja setelah dokumen lengkap diverifikasi.'
            ],
        ]);

        return view('beranda', compact(
            'periodeAktif', 
            'pengumuman',
            'keunggulan',
            'jumlahAlumni', 
            'jumlahPendaftarAktif',
            'faqs'
        ));
    }

    /**
     * Halaman Tentang
     */
    public function tentang()
    {
        return view('tentang');
    }

    /**
     * Halaman Prosedur
     */
    public function prosedur()
    {
        return view('prosedur');
    }

    /**
     * Halaman Cek Kuota
     */
    public function kuota()
    {
        $periodeAktif = Periode::where('status_aktif', true)->get()->map(function($p) {
            $total_kuota = $p->total_kuota;
            $total_terisi = $p->pendaftaran()->where('status', 'diterima')->count();
            $sisa_kuota = $total_kuota - $total_terisi;
            $persen_terisi = ($total_kuota > 0) ? ($total_terisi / $total_kuota) * 100 : 0;

            // Logika Warna dinamis untuk progress bar
            $status_warna = 'text-green-600';
            $bg_warna = 'bg-green-100';
            $progress_warna = 'bg-green-500';

            if($persen_terisi >= 100) {
                $status_warna = 'text-red-600';
                $bg_warna = 'bg-red-100';
                $progress_warna = 'bg-red-500';
            } elseif($persen_terisi >= 75) {
                $status_warna = 'text-amber-600';
                $bg_warna = 'bg-amber-100';
                $progress_warna = 'bg-amber-500';
            }

            return (object)[
                'id' => $p->id,
                'nama' => $p->nama_periode,
                'total_kuota' => $total_kuota,
                'total_terisi' => $total_terisi,
                'sisa_kuota' => $sisa_kuota,
                'persen_terisi' => $persen_terisi,
                'status_warna' => $status_warna,
                'bg_warna' => $bg_warna,
                'progress_warna' => $progress_warna,
            ];
        });

        $totalKuota = Periode::sum('total_kuota');
        $totalTerisi = Pendaftaran::where('status', 'diterima')->count();
        $totalSisa = $totalKuota - $totalTerisi;

        $statistik = (object)[
            'total_kuota' => $totalKuota,
            'total_peserta' => $totalTerisi,
            'total_sisa' => $totalSisa
        ];

        return view('kuota', compact('periodeAktif', 'statistik'));
    }

    /**
     * Halaman Panduan & FAQ
     */
    public function bantuan()
    {
        $panduan = collect([
            (object)[
                'judul' => 'Tata Tertib Magang',
                'icon' => 'fa-gavel',
                'konten' => [
                    'Mahasiswa wajib hadir tepat waktu sesuai jam kerja yang ditentukan.',
                    'Mengenakan pakaian rapi, sopan, dan formal (Kemeja/Almamater).',
                    'Menjaga kerahasiaan data dan dokumen internal lembaga.',
                    'Dilarang melakukan perbuatan yang mencemarkan nama baik Ombudsman RI.'
                ]
            ],
            (object)[
                'judul' => 'Jadwal & Hari Kerja',
                'icon' => 'fa-calendar-days',
                'konten' => [
                    'Hari Kerja: Senin s/d Jumat.',
                    'Jam Kerja: 08.00 WIB s/d 16.00 WIB.',
                    'Istirahat: 12.00 WIB s/d 13.00 WIB (Jumat: 11.30 - 13.00).',
                    'Libur resmi mengikuti kalender nasional dan kebijakan kantor.'
                ]
            ],
        ]);

        $faqs = collect([
            (object)[
                'pertanyaan' => 'Apakah program magang ini dipungut biaya?',
                'jawaban' => 'Tidak. Seluruh proses pendaftaran hingga pelaksanaan magang di Ombudsman RI Jawa Timur tidak dipungut biaya apapun (Gratis).'
            ],
            (object)[
                'pertanyaan' => 'Berapa lama durasi magang di Ombudsman?',
                'jawaban' => 'Durasi magang umumnya berkisar antara 1 hingga 3 bulan, menyesuaikan dengan kebijakan kurikulum kampus pendaftar.'
            ],
            (object)[
                'pertanyaan' => 'Apakah saya akan mendapatkan sertifikat?',
                'jawaban' => 'Ya. Peserta yang telah menyelesaikan program magang sesuai periode yang ditentukan akan mendapatkan Sertifikat Resmi dari Ombudsman RI.'
            ],
            (object)[
                'pertanyaan' => 'Apa saja dokumen yang harus saya siapkan?',
                'jawaban' => 'Dokumen utama meliputi: Surat Pengantar Kampus, Proposal Magang, CV terbaru, dan Kartu Hasil Studi (KHS) terakhir.'
            ],
            (object)[
                'pertanyaan' => 'Apakah boleh mendaftar secara berkelompok?',
                'jawaban' => 'Boleh. Namun setiap anggota kelompok tetap diwajibkan membuat akun dan mengunggah dokumen pendaftaran masing-masing di portal ini.'
            ],
            (object)[
                'pertanyaan' => 'Bagaimana sistem kerja magang (WFH atau WFO)?',
                'jawaban' => 'Sistem kerja saat ini adalah Work From Office (WFO) atau hadir langsung di kantor Ombudsman RI Jatim sesuai jam kerja yang berlaku.'
            ],
            (object)[
                'pertanyaan' => 'Kapan saya akan menerima hasil seleksi?',
                'jawaban' => 'Hasil seleksi akan diumumkan melalui dashboard akun Anda dan email resmi maksimal 14 hari kerja setelah dokumen lengkap diverifikasi.'
            ],
            (object)[
                'pertanyaan' => 'Mahasiswa semester berapa yang boleh mendaftar?',
                'jawaban' => 'Terbuka untuk mahasiswa aktif (umumnya minimal semester 5) yang telah mendapatkan izin magang dari perguruan tinggi terkait.'
            ],
        ]);

        return view('bantuan', compact('panduan', 'faqs'));
    }

    public function kontak()
    {
        return view('kontak');
    }

    public function pengumumanDetail($slug)
    {
        // Cari pengumuman yang kalau judulnya di-slugkan hasilnya sama dengan URL
        $p = Pengumuman::all()->filter(function($item) use ($slug) {
            return Str::slug($item->judul) == $slug;
        })->first();

        // Fallback: Jika tidak ketemu, coba cari berdasarkan ID jika URL-nya angka
        if (!$p && is_numeric($slug)) {
            $p = Pengumuman::find($slug);
        }

        if (!$p) {
            abort(404, 'Pengumuman tidak ditemukan.');
        }
        
        return view('pengumuman.detail', compact('p'));
    }
}

