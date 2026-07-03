@extends('layouts.dashboard')

@section('title', 'Daftar Magang | Ombudsman RI Jawa Timur')

@section('content')

<div class="max-w-4xl mx-auto">
    {{-- Page Title & UX Guide --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px] dash-reveal">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Pilih Posisi Magang</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Langkah awal untuk memulai perjalanan Anda</p>
        </div>
    </div>

    {{-- Progress Steps Guide --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10 dash-reveal">
        <div class="bg-blue-50/50 p-5 rounded-3xl border border-blue-100/50 flex items-start gap-4">
            <div class="w-8 h-8 rounded-xl bg-ombu-blue text-white flex items-center justify-center font-bold text-xs flex-shrink-0">1</div>
            <div>
                <p class="text-[10px] font-bold text-ombu-blue uppercase tracking-widest">Pilih Batch</p>
                <p class="text-[9px] text-slate-500 font-medium leading-tight mt-1">Tentukan periode magang sesuai jadwal kuliah.</p>
            </div>
        </div>
        <div class="bg-gray-50/50 p-5 rounded-3xl border border-gray-100 flex items-start gap-4">
            <div class="w-8 h-8 rounded-xl bg-white border border-gray-200 text-gray-400 flex items-center justify-center font-bold text-xs flex-shrink-0">2</div>
            <div>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kirim Berkas</p>
                <p class="text-[9px] text-slate-400 font-medium leading-tight mt-1">Unggah dokumen prasyarat sesuai SOP.</p>
            </div>
        </div>
    </div>
</div>

{{-- Alert: Sudah Ada Pengajuan Aktif --}}
@if($pendaftaranAktif)
<div class="mb-10 p-6 bg-gradient-to-br from-amber-50 to-orange-50 border border-amber-100 rounded-[2rem] flex flex-col md:flex-row items-center gap-6 relative overflow-hidden dash-reveal">
    <div class="w-12 h-12 bg-white text-amber-500 rounded-2xl flex items-center justify-center text-xl flex-shrink-0 relative z-10 border border-amber-100">
        <i class="fa-solid fa-business-time"></i>
    </div>
    <div class="flex-grow text-center md:text-left relative z-10">
        <h3 class="text-sm font-extrabold text-amber-900 mb-1 leading-none">Pendaftaran Sedang Berlangsung</h3>
        <p class="text-xs text-amber-700/80 font-medium leading-relaxed max-w-lg">
            Selesaikan pengajuan pada periode <span class="bg-amber-100 px-1.5 py-0.5 rounded text-amber-900 font-bold">{{ $pendaftaranAktif->periode->nama_periode }}</span> sebelum mendaftar baru.
        </p>
    </div>
    <a href="{{ route('pendaftaran.status') }}" 
       class="flex-shrink-0 bg-white text-amber-600 px-6 py-3 rounded-xl text-[9px] font-bold uppercase tracking-widest hover:bg-amber-600 hover:text-white transition-all border border-amber-200/50 whitespace-nowrap relative z-10">
       Cek Status <i class="fa-solid fa-chevron-right ml-1"></i>
    </a>
</div>
@endif

@if(session('error'))
<div class="mb-8 p-4 bg-red-50 border border-red-100 rounded-2xl flex items-center gap-3">
    <div class="w-8 h-8 bg-red-500 text-white rounded-lg flex items-center justify-center text-xs">
        <i class="fa-solid fa-circle-xmark"></i>
    </div>
    <p class="text-xs font-bold text-red-700">{{ session('error') }}</p>
</div>
@endif

{{-- Batch Listing --}}
<div class="space-y-8">
    @foreach($periodes as $p)
    @php
        $is_open = $p->status_aktif;
    @endphp
    <div class="bg-white rounded-[2rem] border border-gray-100 overflow-hidden flex flex-col transition-all dash-reveal {{ !$is_open ? 'opacity-70 bg-gray-50/50' : '' }}">
        
        {{-- Batch Header --}}
        <div class="p-6 md:p-8 border-b border-gray-50 bg-gray-50/20">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left">
                <div class="flex-grow">
                    <div class="flex flex-col md:flex-row items-center gap-3 mb-4 md:mb-2">
                         <h3 class="text-xl md:text-2xl font-semibold text-ombu-dark tracking-tight">{{ $p->nama_periode }}</h3>
                         @if($is_open)
                            <span class="bg-green-50 text-green-600 px-4 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border border-green-100">Aktif</span>
                         @else
                            <span class="bg-gray-100 text-gray-400 px-4 py-1 rounded-full text-[9px] font-bold uppercase tracking-widest border border-gray-200">Selesai</span>
                         @endif
                    </div>
                    <div class="flex flex-col md:flex-row items-center justify-center md:justify-start gap-3 md:gap-4 text-[10px] text-gray-400 font-medium uppercase tracking-widest">
                        <span class="bg-white/50 px-3 py-1 rounded-lg border border-gray-100/50">{{ \Carbon\Carbon::parse($p->tanggal_mulai)->translatedFormat('d M Y') }} — {{ \Carbon\Carbon::parse($p->tanggal_selesai)->translatedFormat('d M Y') }}</span>
                        <span class="hidden md:inline text-gray-200">|</span>
                        <span class="text-ombu-blue font-bold">{{ $p->total_kuota - $p->kuota_terisi }} Slot Tersedia</span>
                    </div>
                </div>
                
                @php
                    $sisa = $p->total_kuota - $p->kuota_terisi;
                    $full = $sisa <= 0;
                @endphp

                <div class="flex-shrink-0 mt-4 md:mt-0 w-full md:w-auto">
                    @if($pendaftaranAktif)
                        <div class="w-full md:w-32 py-3 md:py-4 text-center text-gray-300 text-[10px] font-bold uppercase tracking-widest bg-gray-50 rounded-xl border border-gray-100">Terkunci</div>
                    @elseif($is_open && !$full)
                        <a href="{{ route('pendaftaran.baru', $p->id) }}" 
                           class="w-full md:w-auto px-8 py-3 md:py-4 rounded-xl bg-ombu-blue text-white text-[10px] font-bold uppercase tracking-[0.1em] hover:bg-ombu-dark transition-all inline-flex justify-center items-center gap-2 shadow-lg shadow-blue-900/10 active:scale-[0.98]">
                           Pilih Batch <i class="fa-solid fa-chevron-right text-[8px] opacity-70"></i>
                        </a>
                    @else
                        <div class="w-full md:w-32 py-3 md:py-4 text-center text-gray-400 text-[10px] font-bold uppercase tracking-widest bg-gray-100 rounded-xl border border-gray-200">{{ $full ? 'Penuh' : 'Tutup' }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Help Section --}}
<div class="mt-20 text-center dash-reveal">
    <p class="text-xs text-gray-400 mb-6">Punya pertanyaan seputar proses pendaftaran?</p>
    <a href="{{ route('bantuan') }}" class="inline-flex items-center gap-3 bg-white border border-gray-200 px-8 py-4 rounded-2xl text-[10px] font-bold text-gray-600 uppercase tracking-widest hover:border-ombu-blue hover:text-ombu-blue transition-all">
        <i class="fa-solid fa-circle-question text-base opacity-40"></i> Pelajari Cara Mendaftar
    </a>
</div>

</div>
@endsection
