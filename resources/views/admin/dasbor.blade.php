@extends('layouts.admin')

@section('title', 'Dashboard Admin | Ombudsman RI Jatim')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Ringkasan Aktivitas</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Status terkini sistem pendaftaran magang</p>
        </div>
        <div class="flex items-center justify-center md:justify-start gap-4">
            <div class="px-4 py-2 bg-white rounded-xl border border-gray-100 shadow-sm flex items-center gap-3">
                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">{{ now()->translatedFormat('d F Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Stats Grid --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        @php
            $statCards = [
                ['label' => 'Total Pelamar', 'val' => $stats->total_pendaftar, 'sub' => 'Mahasiswa Terdaftar', 'icon' => 'fa-users', 'bg' => 'bg-blue-50', 'text' => 'text-ombu-blue'],
                ['label' => 'Perlu Review', 'val' => $stats->perlu_verifikasi, 'sub' => 'Antrean Verifikasi', 'icon' => 'fa-clock', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600'],
                ['label' => 'Lolos Seleksi', 'val' => $stats->diterima, 'sub' => 'Kandidat Diterima', 'icon' => 'fa-user-check', 'bg' => 'bg-green-50', 'text' => 'text-green-600'],
                ['label' => 'Kuota Terisi', 'val' => $stats->kuota_terisi . ' / ' . $stats->total_kuota, 'sub' => 'Kapasitas Batch', 'icon' => 'fa-chart-pie', 'bg' => 'bg-purple-50', 'text' => 'text-purple-600'],
            ];
        @endphp

        @foreach($statCards as $card)
        <div class="bg-white p-5 md:p-8 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-md transition-all group">
            <div class="w-10 h-10 {{ $card['bg'] }} {{ $card['text'] }} rounded-xl flex items-center justify-center mb-4 md:mb-6 group-hover:scale-110 transition-transform">
                <i class="fa-solid {{ $card['icon'] }} text-sm"></i>
            </div>
            <p class="text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-1">{{ $card['label'] }}</p>
            <h3 class="text-xl md:text-2xl font-semibold text-gray-900 tracking-tight">{{ $card['val'] }}</h3>
            <p class="text-[9px] text-gray-400 mt-2 font-medium">{{ $card['sub'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Recent Applications --}}
        <div class="lg:col-span-8">
            <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-gray-50 flex items-center justify-between bg-gray-50/30">
                    <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Pendaftar Terbaru</h3>
                    <a href="{{ route('admin.pendaftaran') }}" class="text-[10px] font-bold text-ombu-blue hover:underline uppercase tracking-widest">Lihat Semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <tbody class="divide-y divide-gray-50">
                            @forelse($pendaftar_terbaru as $p)
                            <tr class="hover:bg-gray-50/50 transition-colors group">
                                <td class="px-8 py-5">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-ombu-blue font-bold shadow-sm">
                                            {{ strtoupper(substr($p->pengguna?->nama ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-semibold text-gray-900">{{ $p->pengguna?->nama ?? 'Pengguna Dihapus' }}</p>
                                            <p class="text-[10px] text-gray-400 font-medium">{{ $p->pengguna?->profil?->kampus ?? 'Umum' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-5">
                                    <span class="text-[10px] font-bold text-gray-500 bg-gray-50 px-3 py-1 rounded-lg">{{ $p->periode?->nama_periode ?? 'Periode Dihapus' }}</span>
                                </td>
                                <td class="px-8 py-5">
                                    @php
                                        $statusClass = [
                                            'menunggu_verifikasi' => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'diproses' => 'bg-blue-50 text-blue-600 border-blue-100',
                                            'diterima' => 'bg-green-50 text-green-600 border-green-100',
                                            'ditolak' => 'bg-red-50 text-red-600 border-red-100'
                                        ][$p->status] ?? 'bg-gray-50 text-gray-400 border-gray-100';
                                    @endphp
                                    <span class="text-[9px] font-bold uppercase tracking-widest {{ $statusClass }} px-3 py-1 rounded-lg border">
                                        {{ str_replace('_', ' ', $p->status) }}
                                    </span>
                                </td>
                                <td class="px-8 py-5 text-right">
                                    <a href="{{ route('admin.seleksi.detail', $p->id) }}" class="w-9 h-9 bg-white border border-gray-100 rounded-xl flex items-center justify-center text-gray-400 hover:text-ombu-blue hover:border-ombu-blue transition-all shadow-sm">
                                        <i class="fa-solid fa-arrow-right text-xs"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td class="px-8 py-16 text-center text-xs text-gray-400 italic font-medium">Belum ada aktivitas pendaftaran hari ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar Widgets --}}
        <div class="lg:col-span-4 space-y-8">
            {{-- Active Batch Card --}}
            <div class="bg-gradient-to-br from-blue-50 to-white p-8 rounded-[2.5rem] border border-blue-100 relative overflow-hidden group">
                <div class="absolute top-0 right-0 w-32 h-32 bg-ombu-blue/5 rounded-full -mr-16 -mt-16 blur-2xl group-hover:bg-ombu-blue/10 transition-all"></div>
                
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-8">
                        <p class="text-[9px] font-bold text-ombu-blue uppercase tracking-[0.2em]">Periode Aktif</p>
                        @if($periode_aktif)
                            <span class="flex items-center gap-2 bg-green-50 text-green-600 px-3 py-1 rounded-lg text-[8px] font-bold uppercase tracking-widest border border-green-200">
                                <span class="w-1 h-1 bg-current rounded-full animate-pulse"></span>
                                Live
                            </span>
                        @else
                            <span class="bg-red-50 text-red-500 px-3 py-1 rounded-lg text-[8px] font-bold uppercase tracking-widest border border-red-200">Offline</span>
                        @endif
                    </div>
                    <h4 class="text-xl font-semibold mb-8 tracking-tight leading-snug text-slate-900">
                        {{ $periode_aktif ? $periode_aktif->nama_periode : 'Tidak Ada Periode Aktif' }}
                    </h4>
                    <a href="{{ route('admin.periode') }}" class="block w-full py-4 bg-white hover:bg-blue-50 rounded-2xl text-[10px] font-bold text-ombu-blue text-center uppercase tracking-[0.2em] transition-all border border-blue-100 shadow-sm">
                        Kelola Batch
                    </a>
                </div>
            </div>

            {{-- Quota Widget --}}
            <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm">
                <h3 class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-8">Kapasitas Batch Magang</h3>
                @if($periode_aktif)
                    @php
                        $percent = ($periode_aktif->total_kuota > 0) ? ($periode_aktif->kuota_terisi / $periode_aktif->total_kuota) * 100 : 0;
                    @endphp
                    <div>
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-xs font-bold text-gray-700">{{ $periode_aktif->nama_periode }}</span>
                            <span class="text-xs font-bold text-gray-900">{{ $periode_aktif->kuota_terisi }} / {{ $periode_aktif->total_kuota }}</span>
                        </div>
                        <div class="w-full bg-slate-100 h-2.5 rounded-full overflow-hidden border border-slate-200/50">
                            <div class="bg-ombu-blue h-full rounded-full transition-all duration-1000" style="width: {{ $percent }}%"></div>
                        </div>
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fa-solid fa-layer-group text-gray-200 text-4xl mb-4"></i>
                        <p class="text-[10px] text-gray-300 font-bold uppercase tracking-widest">Belum ada periode aktif</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
</div>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fadeIn { animation: fadeIn 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
</style>

@endsection
