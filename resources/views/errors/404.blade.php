@extends('layouts.main')

@section('title', 'Halaman Tidak Ditemukan | SIPMOJATIM')

@section('content')
<section class="min-h-[70vh] flex items-center justify-center bg-gray-50 py-20">
    <div class="max-w-xl mx-auto px-6 text-center reveal">
        
        {{-- 404 Art --}}
        <div class="text-[120px] md:text-[150px] font-black text-ombu-blue/10 leading-none select-none relative mb-8">
            404
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="w-20 h-20 md:w-24 md:h-24 bg-white rounded-full flex items-center justify-center shadow-xl shadow-gray-200/50">
                    <i class="fa-solid fa-route text-3xl md:text-4xl text-ombu-orange"></i>
                </div>
            </div>
        </div>
        
        <h1 class="text-2xl md:text-4xl font-bold text-ombu-dark mb-4">Waduh! Halaman Tidak Ditemukan</h1>
        <p class="text-gray-500 mb-10 leading-relaxed text-sm md:text-base px-4">
            Maaf, tautan atau halaman yang Anda tuju mungkin telah dipindahkan, diubah namanya, atau memang tidak pernah ada. Mari kembali ke jalan yang benar!
        </p>
        
        <a href="{{ url('/') }}" class="inline-flex items-center justify-center gap-3 bg-ombu-blue text-white px-8 py-3.5 md:py-4 rounded-xl text-sm font-bold shadow-lg shadow-blue-900/10 hover:bg-ombu-dark hover:-translate-y-1 transition-all group">
            <i class="fa-solid fa-house text-xs group-hover:-translate-x-1 transition-transform"></i>
            Kembali ke Beranda
        </a>
        
    </div>
</section>
@endsection
