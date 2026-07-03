@extends('layouts.admin')

@section('title', 'SOP Petugas | Admin Ombudsman')

@section('content')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-0">
    {{-- Header --}}
    <div class="mb-10">
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">SOP Petugas Seleksi</h1>
        <p class="text-slate-500 text-sm mt-2">Standar Operasional Prosedur pengelolaan pemagangan Ombudsman RI Jawa Timur.</p>
    </div>

    <div class="grid gap-6">
        {{-- Section 1: Verifikasi --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-10 h-10 bg-blue-50 text-ombu-blue rounded-xl flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-shield"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">1. Verifikasi Berkas & Administrasi</h3>
            </div>
            <div class="space-y-4">
                <p class="text-sm text-slate-600 leading-relaxed">Petugas wajib memastikan setiap pendaftar telah mengunggah dokumen-dokumen berikut dalam format PDF:</p>
                <ul class="grid md:grid-cols-2 gap-3">
                    @foreach([
                        'Surat Pengantar (Resmi dari Kampus)',
                        'Proposal Rencana Magang',
                        'Curriculum Vitae (CV) Terbaru',
                        'KHS Terakhir (Transkrip Nilai)'
                    ] as $item)
                    <li class="flex items-center gap-3 text-xs text-slate-600 p-3 bg-slate-50 rounded-xl">
                        <i class="fa-solid fa-circle-check text-green-500 text-[10px]"></i> {{ $item }}
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        {{-- Section 2: Kriteria Penilaian --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-10 h-10 bg-amber-50 text-amber-600 rounded-xl flex items-center justify-center text-lg">
                    <i class="fa-solid fa-filter"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">2. Kriteria Penilaian & Kelayakan</h3>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="p-5 border border-slate-50 rounded-2xl">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Relevansi</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Program studi harus relevan dengan syarat magang.</p>
                </div>
                <div class="p-5 border border-slate-50 rounded-2xl">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Kapasitas</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Pastikan kuota pada periode terkait masih mencukupi sebelum menerima.</p>
                </div>
                <div class="p-5 border border-slate-50 rounded-2xl">
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-2">Waktu</p>
                    <p class="text-xs text-slate-600 leading-relaxed">Rentang waktu magang yang diajukan tidak boleh melebihi durasi periode.</p>
                </div>
            </div>
        </div>

        {{-- Section 3: Alur Keputusan --}}
        <div class="bg-white rounded-2xl border border-slate-100 p-8">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-10 h-10 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center text-lg">
                    <i class="fa-solid fa-code-branch"></i>
                </div>
                <h3 class="text-base font-bold text-slate-800">3. Alur Pengambilan Keputusan</h3>
            </div>
            <div class="relative pl-8 border-l-2 border-slate-50 space-y-8">
                <div>
                    <div class="absolute -left-[9px] top-0 w-4 h-4 bg-white border-4 border-ombu-blue rounded-full"></div>
                    <p class="text-xs font-bold text-slate-800 mb-1">Tandai Diproses</p>
                    <p class="text-[11px] text-slate-500">Gunakan jika berkas sudah lengkap namun memerlukan diskusi internal lebih lanjut.</p>
                </div>
                <div>
                    <div class="absolute -left-[9px] top-0 translate-y-[88px] w-4 h-4 bg-white border-4 border-green-500 rounded-full"></div>
                    <p class="text-xs font-bold text-slate-800 mb-1">Terima Pendaftaran</p>
                    <p class="text-[11px] text-slate-500">Dilakukan jika semua syarat terpenuhi. Email notifikasi akan dikirim otomatis dan kuota berkurang.</p>
                </div>
                <div>
                    <div class="absolute -left-[9px] top-0 translate-y-[176px] w-4 h-4 bg-white border-4 border-red-400 rounded-full"></div>
                    <p class="text-xs font-bold text-slate-800 mb-1">Tolak Pendaftaran</p>
                    <p class="text-[11px] text-slate-500">Wajib memberikan catatan/feedback yang jelas agar mahasiswa mengetahui alasan penolakan.</p>
                </div>
            </div>
        </div>

        {{-- Note --}}
        <div class="p-6 bg-blue-50 border border-blue-100 rounded-2xl text-ombu-dark flex items-center gap-6">
            <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shrink-0 text-ombu-blue shadow-sm">
                <i class="fa-solid fa-triangle-exclamation text-xl"></i>
            </div>
            <div>
                <p class="text-xs font-bold mb-1 uppercase tracking-widest text-ombu-blue">Penting</p>
                <p class="text-[11px] text-slate-600 leading-relaxed">Setiap tindakan yang diambil oleh petugas terekam dalam sistem. Harap berhati-hati dalam menekan tombol keputusan akhir karena berdampak langsung pada data kuota.</p>
            </div>
        </div>
    </div>
</div>

@endsection
