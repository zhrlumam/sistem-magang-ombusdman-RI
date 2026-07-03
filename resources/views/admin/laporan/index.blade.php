@extends('layouts.admin')

@section('title', 'Laporan | Admin Ombudsman')

@section('content')

<div class="max-w-6xl mx-auto">
    {{-- Header Section --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px]">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Ringkasan Laporan</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Data statistik pendaftaran magang terbaru</p>
        </div>
        
        <div class="flex items-center justify-center md:justify-start gap-3">
            <a href="{{ route('admin.export.pdf') }}" target="_blank" class="bg-white border border-gray-100 text-gray-500 px-6 py-3 rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 transition-all flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-pdf text-red-400"></i> PDF
            </a>
            <a href="{{ route('admin.export.excel') }}" class="bg-white border border-gray-100 text-gray-500 px-6 py-3 rounded-2xl text-[10px] font-bold uppercase tracking-widest hover:bg-gray-50 transition-all flex items-center gap-2 shadow-sm">
                <i class="fa-solid fa-file-excel text-green-500"></i> Excel
            </a>
        </div>
    </div>

    {{-- Compact Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Pendaftar</p>
            <h3 class="text-xl font-black text-slate-900">{{ $total }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 text-green-500">Diterima</p>
            <h3 class="text-xl font-black text-slate-900">{{ $diterima }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 text-ombu-blue">Menunggu</p>
            <h3 class="text-xl font-black text-slate-900">{{ $menunggu }}</h3>
        </div>
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1 text-red-400">Ditolak</p>
            <h3 class="text-xl font-black text-slate-900">{{ $ditolak }}</h3>
        </div>
    </div>

    <div class="max-w-2xl mx-auto">
        {{-- Trends - Simplified --}}
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="p-6 border-b border-slate-50">
                <h3 class="text-[10px] font-black text-slate-900 uppercase tracking-widest">Tren Batch</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @forelse($periodeStats as $ps)
                    <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100/50">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white rounded-xl flex items-center justify-center text-slate-400">
                                <i class="fa-solid fa-calendar-alt text-[10px]"></i>
                            </div>
                            <span class="text-[11px] font-bold text-slate-700">{{ $ps->nama_periode }}</span>
                        </div>
                        <span class="text-[11px] font-black text-slate-900">{{ $ps->pendaftaran_count }} <span class="text-[8px] text-slate-300 font-bold ml-1 uppercase">Mhs</span></span>
                    </div>
                    @empty
                    <p class="text-center py-6 text-[10px] text-slate-300 font-bold uppercase tracking-widest">Belum ada data</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="mt-10 text-center">
        <p class="text-[9px] text-slate-300 font-black uppercase tracking-[0.4em] italic leading-none">Internal Report System - Ombudsman RI Jatim</p>
    </div>
</div>

@endsection
