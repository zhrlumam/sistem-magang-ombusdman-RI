@extends('layouts.dashboard')

@section('title', 'Dashboard | Ombudsman Jatim')

@section('content')

<div class="max-w-4xl mx-auto">
    
    {{-- Header --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px] dash-reveal">
        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 mb-2">Portal Pendaftaran Magang</p>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Selamat Datang, {{ explode(' ', $pengguna?->nama ?? 'Mahasiswa')[0] }}!</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Pantau progres pendaftaran magang Anda</p>
        </div>
        @if(!$pengguna->pendaftaran->first())
            <a href="{{ route('pendaftaran.index') }}" class="inline-flex items-center justify-center gap-3 bg-ombu-blue text-white px-8 py-3.5 rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-blue-700 transition-all shadow-lg shadow-blue-900/10 active:scale-95 w-full md:w-auto">
                <i class="fa-solid fa-plus-circle text-xs"></i>
                Daftar Magang Baru
            </a>
        @endif
    </div>

    {{-- Unified Main Card --}}
    <div class="space-y-8">
        
        {{-- Status Section --}}
        <div class="bg-white rounded-[2.5rem] p-8 md:p-12 border border-gray-100 shadow-sm overflow-hidden relative group dash-reveal">
            {{-- Decorative accent --}}
            <div class="absolute top-0 right-0 w-32 h-32 bg-blue-50/50 rounded-full -mr-16 -mt-16 blur-3xl group-hover:bg-blue-100/50 transition-all"></div>
            
            <div class="relative z-10">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-12 text-center md:text-left">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Progres Pengajuan</p>
                    @php
                        $pt = $pengguna->pendaftaran->first();
                    @endphp
                    @if($pt)
                        <div class="px-4 py-1.5 rounded-full {{ $pt->status == 'diterima' ? 'bg-green-50 text-green-600' : ($pt->status == 'ditolak' ? 'bg-red-50 text-red-600' : 'bg-blue-50 text-ombu-blue') }} text-[9px] font-black uppercase tracking-widest border border-current opacity-80 shadow-sm">
                            <span class="flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-current animate-pulse"></span>
                                {{ str_replace('_', ' ', $pt->status) }}
                            </span>
                        </div>
                    @endif
                </div>

                @php
                    $steps = [
                        ['label' => 'Berkas', 'icon' => 'fa-file-signature'],
                        ['label' => 'Verifikasi', 'icon' => 'fa-user-check'],
                        ['label' => 'Hasil', 'icon' => 'fa-award'],
                    ];
                    
                    $currentStep = 0;
                    if ($pt) {
                        if ($pt->status == 'diajukan' || $pt->status == 'menunggu_verifikasi') $currentStep = 1;
                        if (in_array($pt->status, ['diterima', 'ditolak'])) $currentStep = 2;
                    }
                @endphp

                <div class="relative flex justify-between items-center px-4 md:px-20 mb-16">
                    {{-- Line --}}
                    <div class="absolute top-1/2 left-20 right-20 h-0.5 bg-gray-50 -translate-y-1/2 -z-0">
                        <div class="h-full bg-ombu-blue transition-all duration-1000" style="width: {{ ($currentStep / (count($steps) - 1)) * 100 }}%"></div>
                    </div>

                    @foreach($steps as $index => $step)
                        <div class="relative z-10 flex flex-col items-center">
                            <div class="w-12 h-12 md:w-14 md:h-14 rounded-2xl flex items-center justify-center text-base transition-all duration-500 {{ $currentStep >= $index ? 'bg-ombu-blue text-white shadow-xl shadow-blue-900/10' : 'bg-white text-gray-200 border border-gray-100' }}">
                                <i class="fa-solid {{ $step['icon'] }}"></i>
                            </div>
                            <span class="absolute -bottom-8 text-[9px] font-bold uppercase tracking-widest {{ $currentStep >= $index ? 'text-gray-800' : 'text-gray-300' }}">{{ $step['label'] }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="text-center">
                    @if($pt)
                        <div class="flex flex-col items-center">
                            <p class="text-lg md:text-xl text-gray-600 leading-relaxed max-w-2xl mx-auto">
                                @if($pt->status == 'diterima')
                                    <h3 class="text-lg font-black text-gray-900 mb-2 flex items-center justify-center gap-2">
                                        Pendaftaran Diterima! <i class="fa-solid fa-medal text-yellow-500 text-xl"></i>
                                    </h3>
                                    <p class="text-[11px] text-gray-600 font-medium leading-relaxed mb-4">
                                        Selamat <span class="font-bold text-gray-900">"{{ $pengguna?->nama ?? 'Siswa' }}"</span>! Anda telah dinyatakan <span class="text-green-600 font-bold">Diterima</span> untuk magang pada <span class="font-bold text-ombu-blue border-b-2 border-blue-100">{{ $pt->periode?->nama_periode ?? 'Periode Terhapus' }}</span>.
                                    </p>
                                    @if($pt->catatan)
                                        <div class="mt-4 p-4 bg-green-50/50 border border-green-100 rounded-2xl text-[11px] text-green-600 font-medium italic text-center">
                                            <span class="block text-[9px] font-black uppercase tracking-widest text-green-400 mb-1 not-italic">Pesan Admin:</span>
                                            "{{ $pt->catatan }}"
                                        </div>
                                    @endif
                                @elseif($pt->status == 'ditolak')
                                    <h3 class="text-lg font-black text-gray-900 mb-2">Pendaftaran Ditolak</h3>
                                    <p class="text-[11px] text-gray-600 font-medium leading-relaxed mb-4">
                                        Mohon maaf <span class="font-bold text-gray-900">"{{ $pengguna?->nama ?? 'Siswa' }}"</span>, pendaftaran Anda belum berhasil di periode ini.
                                    </p>
                                    @if($pt->catatan)
                                        <div class="mt-4 p-4 bg-red-50/50 border border-red-100 rounded-2xl text-[11px] text-red-600 font-medium italic text-center">
                                            <span class="block text-[9px] font-black uppercase tracking-widest text-red-400 mb-1 not-italic">Alasan Penolakan:</span>
                                            "{{ $pt->catatan }}"
                                        </div>
                                    @endif
                                @else
                                    Berkas Anda saat ini sedang dalam tahap <span class="font-bold text-gray-900">Verifikasi Utama</span> oleh tim Admin.
                                @endif
                            </p>
                            @if($pt->status != 'diterima' && $pt->status != 'ditolak')
                                <span class="mt-6 text-[10px] font-bold text-ombu-orange bg-orange-50 px-5 py-2.5 rounded-xl border border-orange-100/50 inline-flex items-center gap-2">
                                    <i class="fa-solid fa-clock-rotate-left opacity-50"></i>
                                    Estimasi hasil maksimal 14 hari kerja setelah dokumen lengkap.
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="py-6">
                            <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-100">
                                <i class="fa-solid fa-folder-open text-gray-200 text-xl"></i>
                            </div>
                            <p class="text-xs text-gray-400 font-medium italic">"Belum ada pengajuan pendaftaran aktif"</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

        {{-- Action Cards Grid --}}
        <div class="grid md:grid-cols-3 gap-6">
            <a href="{{ route('pendaftaran.status') }}" class="group bg-white p-8 rounded-[2rem] border border-gray-100 hover:border-ombu-blue hover:shadow-xl hover:shadow-blue-900/5 transition-all dash-reveal">
                <div class="w-10 h-10 bg-blue-50 text-ombu-blue rounded-xl flex items-center justify-center mb-6 group-hover:bg-ombu-blue group-hover:text-white transition-all">
                    <i class="fa-solid fa-clipboard-check text-sm"></i>
                </div>
                <h4 class="text-[10px] font-bold text-gray-900 uppercase tracking-widest mb-2">Status Berkas</h4>
                <p class="text-[10px] text-gray-400 font-medium leading-relaxed">Pantau riwayat dan catatan perbaikan berkas Anda.</p>
            </a>

            <a href="{{ route('pendaftaran.index') }}" class="group bg-white p-8 rounded-[2rem] border border-gray-100 hover:border-ombu-blue hover:shadow-xl hover:shadow-blue-900/5 transition-all dash-reveal">
                <div class="w-10 h-10 bg-orange-50 text-ombu-orange rounded-xl flex items-center justify-center mb-6 group-hover:bg-ombu-orange group-hover:text-white transition-all">
                    <i class="fa-solid fa-chart-pie text-sm"></i>
                </div>
                <h4 class="text-[10px] font-bold text-gray-900 uppercase tracking-widest mb-2">Kuota Magang</h4>
                <p class="text-[10px] text-gray-400 font-medium leading-relaxed">Cek ketersediaan slot magang pada setiap periode.</p>
            </a>

            <a href="{{ route('bantuan') }}" class="group bg-white p-8 rounded-[2rem] border border-gray-100 hover:border-ombu-blue hover:shadow-xl hover:shadow-blue-900/5 transition-all dash-reveal">
                <div class="w-10 h-10 bg-slate-50 text-slate-500 rounded-xl flex items-center justify-center mb-6 group-hover:bg-ombu-dark group-hover:text-white transition-all">
                    <i class="fa-solid fa-circle-question text-sm"></i>
                </div>
                <h4 class="text-[10px] font-bold text-gray-900 uppercase tracking-widest mb-2">Pusat Bantuan</h4>
                <p class="text-[10px] text-gray-400 font-medium leading-relaxed">Informasi lengkap, panduan, dan tanya jawab sistem.</p>
            </a>
        </div>

        {{-- Notifications Section --}}
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden dash-reveal">
            <div class="px-8 py-6 border-b border-gray-50 bg-gray-50/30 flex items-center justify-between">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pesan & Informasi Terbaru</h3>
                <i class="fa-solid fa-bell text-gray-200"></i>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($pengguna->notifikasi->take(5) as $notif)
                    <div class="p-8 hover:bg-gray-50/50 transition-all group relative">
                        @if(!$notif->sudah_dibaca)
                            <div class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-12 bg-ombu-blue rounded-r-full shadow-[2px_0_10px_rgba(14,94,168,0.3)]"></div>
                        @endif
                        <div class="flex gap-6">
                            <div class="w-10 h-10 shrink-0 rounded-xl {{ $notif->sudah_dibaca ? 'bg-gray-50 text-gray-400' : 'bg-blue-50 text-ombu-blue' }} flex items-center justify-center transition-all group-hover:scale-110">
                                <i class="fa-solid {{ $notif->sudah_dibaca ? 'fa-envelope-open' : 'fa-envelope' }} text-sm"></i>
                            </div>
                            <div class="flex-grow">
                                <div class="flex items-center justify-between mb-2">
                                    <h4 class="text-xs font-bold {{ $notif->sudah_dibaca ? 'text-gray-500' : 'text-gray-900' }}">{{ $notif->judul }}</h4>
                                    <span class="text-[9px] font-medium text-gray-300">{{ $notif->created_at ? \Carbon\Carbon::parse($notif->created_at)->diffForHumans() : 'Baru saja' }}</span>
                                </div>
                                <p class="text-[11px] {{ $notif->sudah_dibaca ? 'text-gray-400' : 'text-gray-600' }} leading-relaxed">
                                    {{ $notif->pesan }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 opacity-50">
                            <i class="fa-solid fa-message-slash text-gray-200 text-xl"></i>
                        </div>
                        <p class="text-[10px] text-gray-300 font-bold uppercase tracking-widest italic">Belum ada pesan masuk</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>

</div>

</div>

@endsection
