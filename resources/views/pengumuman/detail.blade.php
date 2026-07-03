@extends('layouts.main')

@section('title', $p->judul . ' | Ombudsman RI Jawa Timur')

@section('content')
<section class="bg-gray-50 py-12 md:py-16">
    <div class="container mx-auto px-4">
        <div class="max-w-4xl mx-auto">
            
            {{-- Breadcrumb --}}
            <nav class="flex mb-8 text-xs font-bold uppercase tracking-widest text-gray-400" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/" class="hover:text-ombu-blue transition-colors">Beranda</a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fa-solid fa-chevron-right text-[10px] mx-2 opacity-30"></i>
                            <span class="text-gray-900">Detail Pengumuman</span>
                        </div>
                    </li>
                </ol>
            </nav>

            {{-- Main Content Card --}}
            <article class="bg-white rounded-[32px] shadow-xl shadow-blue-900/5 overflow-hidden border border-gray-100">
                
                {{-- Hero Image (Reduced Size) --}}
                <div class="h-[200px] md:h-[280px] overflow-hidden border-b border-gray-50">
                    <img src="{{ $p->gambar ? asset($p->gambar) : 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&q=80&w=1200' }}" 
                         class="w-full h-full object-cover object-center" 
                         alt="{{ $p->judul }}">
                </div>

                <div class="p-8 md:p-12">
                    
                    {{-- Header --}}
                    <div class="mb-8">
                        <div class="flex items-center gap-3 mb-4">
                            <span class="px-3 py-1 bg-blue-50 text-ombu-blue text-[10px] font-bold uppercase tracking-widest rounded-lg border border-blue-100">
                                {{ $p->kategori }}
                            </span>
                            <span class="text-xs text-gray-400 font-medium">
                                <i class="fa-regular fa-calendar-check mr-1.5 opacity-60"></i>
                                {{ $p->created_at->translatedFormat('d F Y') }}
                            </span>
                        </div>
                        <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-gray-900 leading-tight">
                            {{ $p->judul }}
                        </h1>
                    </div>

                    {{-- Content --}}
                    <div class="prose prose-blue max-w-none text-gray-600 leading-relaxed space-y-4">
                        {!! nl2br(e($p->isi)) !!}
                    </div>

                    {{-- Footer/Author --}}
                    <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-between">

                        
                        <a href="/" class="flex text-[11px] font-black text-ombu-blue uppercase tracking-widest hover:underline items-center gap-2">
                           <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda
                        </a>
                    </div>

                </div>
            </article>

            {{-- Disclaimer --}}
            <div class="mt-8 text-center text-[10px] text-gray-400 font-medium uppercase tracking-[0.2em]">
                Informasi ini bersifat resmi dan dilindungi oleh Undang-Undang Ombudsman Republik Indonesia
            </div>

        </div>
    </div>
</section>
@endsection
