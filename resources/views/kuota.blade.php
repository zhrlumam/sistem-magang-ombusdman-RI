@extends('layouts.main')

@section('title', 'Informasi Kuota Magang | Ombudsman RI Jawa Timur')

@section('content')

{{-- Header --}}
<section class="bg-ombu-blue py-12 md:py-16 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/5 to-transparent pointer-events-none"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <h1 class="text-3xl md:text-4xl font-semibold text-white mb-2 leading-tight">Informasi Kuota Magang</h1>
    </div>
</section>

{{-- Dashboard Content --}}
<section class="py-12 md:py-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        
        {{-- Ringkasan Sederhana --}}
        <div class="grid grid-cols-2 gap-3 md:gap-6 mb-10 reveal">
            <div class="bg-white p-5 md:p-8 rounded-[24px] border border-green-100 shadow-sm shadow-green-900/5 text-center transition-transform hover:scale-[1.02] duration-500">
                <span class="block text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-2">Total Sisa Kuota</span>
                <h4 class="text-2xl md:text-4xl font-black text-green-600 tracking-tighter">{{ $statistik->total_sisa }}</h4>
                <p class="text-[10px] font-medium text-gray-400 mt-1">Slot Tersedia</p>
            </div>
            <div class="bg-white p-5 md:p-8 rounded-[24px] border border-gray-100 shadow-sm shadow-blue-900/5 text-center opacity-80 transition-transform hover:scale-[1.02] duration-500">
                <span class="block text-[9px] font-bold text-gray-400 uppercase tracking-widest mb-2">Pendaftar Aktif</span>
                <h4 class="text-2xl md:text-4xl font-black text-gray-900 tracking-tighter">{{ $statistik->total_peserta }}</h4>
                <p class="text-[10px] font-medium text-gray-400 mt-1">Sudah Bergabung</p>
            </div>
        </div>

        <div class="mb-8 flex items-center justify-between gap-4 reveal">
            <h3 class="font-bold text-gray-900 text-base md:text-lg">Daftar Periode</h3>
            <span class="text-[9px] md:text-[10px] font-bold text-ombu-blue uppercase tracking-widest flex items-center gap-2 flex-shrink-0">
                <span class="w-2 h-2 bg-ombu-blue rounded-full animate-pulse"></span>
                Update Real-Time
            </span>
        </div>

        {{-- Grid Card Periode --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @foreach($periodeAktif as $p)
            <div class="bg-white rounded-[32px] border border-gray-100 p-6 md:p-8 flex flex-col reveal transition-all hover:border-ombu-blue/30 hover:shadow-2xl hover:shadow-blue-900/5 group">
                <div class="flex items-center justify-between mb-6">
                    @if($p->sisa_kuota > 5)
                        <span class="px-3 py-1 bg-green-50 text-green-600 rounded-lg text-[9px] font-bold uppercase tracking-wider border border-green-100">Tersedia</span>
                    @elseif($p->sisa_kuota > 0)
                        <span class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg text-[9px] font-bold uppercase tracking-wider border border-amber-100">Hampir Penuh</span>
                    @else
                        <span class="px-3 py-1 bg-red-50 text-red-600 rounded-lg text-[9px] font-bold uppercase tracking-wider border border-red-100">Tutup</span>
                    @endif
                    <div class="w-10 h-10 bg-gray-50 rounded-xl flex items-center justify-center text-gray-300 group-hover:bg-ombu-blue group-hover:text-white transition-all duration-500">
                        <i class="fa-solid fa-calendar-check text-sm"></i>
                    </div>
                </div>

                <h4 class="text-base md:text-lg font-bold text-gray-900 mb-6 leading-tight">{{ $p->nama }}</h4>
                
                <div class="bg-slate-50/50 rounded-2xl p-5 mb-8 border border-slate-100">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-xs text-gray-500 font-medium">Sisa Kuota:</span>
                        <span class="text-xl font-black {{ $p->status_warna }} tracking-tight">{{ $p->sisa_kuota }} Slot</span>
                    </div>
                </div>

                <div class="space-y-4 mb-8">
                    <div class="flex justify-between items-center text-[9px] font-bold uppercase tracking-[0.2em] text-gray-400">
                        <span>Progress Kapasitas</span>
                        <span>{{ $p->total_terisi }} / {{ $p->total_kuota }}</span>
                    </div>
                    <div class="w-full bg-gray-100 h-2 rounded-full overflow-hidden">
                        <div class="{{ $p->progress_warna }} h-full transition-all duration-1000 pbar shadow-sm" style="width: 0%" data-w="{{ $p->persen_terisi }}%"></div>
                    </div>
                </div>



                <div class="mt-auto pt-6">
                    @if($p->sisa_kuota > 0)
                        <a href="{{ route('register') }}" class="block w-full text-center bg-ombu-blue text-white py-4 rounded-2xl text-[13px] font-bold hover:bg-ombu-blue-d transition-all shadow-lg shadow-blue-900/10 active:scale-[0.98]">
                            Daftar Sekarang
                        </a>
                    @else
                        <button disabled class="w-full text-center bg-gray-100 text-gray-400 py-4 rounded-2xl text-[13px] font-bold cursor-not-allowed">
                            Kapasitas Penuh
                        </button>
                    @endif
                </div>
            </div>
            @endforeach
        </div>

        {{-- Notifikasi --}}
        <div class="reveal">
            <div class="bg-blue-50/50 border border-blue-100 rounded-[24px] p-8 text-center">
                <p class="text-xs md:text-sm text-blue-700 font-medium leading-relaxed">
                    Butuh bantuan mengenai penempatan magang? <br class="hidden md:block">
                    <a href="{{ route('bantuan') }}" class="font-bold underline decoration-blue-200 underline-offset-4">Kunjungi halaman Bantuan</a> atau hubungi admin via WhatsApp.
                </p>
            </div>
        </div>
    </div>
</section>



@endsection
