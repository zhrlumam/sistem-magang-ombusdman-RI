@extends('layouts.main')

@section('title', 'Beranda | Program Magang Ombudsman RI Jawa Timur')

@section('content')

{{-- 1. Hero Section (Light & Clean) --}}
<section class="relative overflow-hidden flex items-center min-h-[85vh] md:min-h-[95vh] bg-white">
    
    {{-- Background Image & Overlays --}}
    <div class="absolute inset-0 z-0">
        <img src="{{ asset('images/hero_magang.jpeg') }}" alt="Background" class="w-full h-full object-cover opacity-25">
        {{-- Light Overlay for Readability --}}
        <div class="absolute inset-0 bg-gradient-to-r from-white via-white/80 to-white/40"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-white via-transparent to-white/60"></div>
    </div>

    <div class="max-w-6xl mx-auto px-6 sm:px-8 relative z-10 w-full">
        <div class="max-w-3xl">
            <div class="reveal text-left">
                
                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 leading-tight mb-4 tracking-tight">
                    Mulai Karir <br class="hidden md:block"> 
                    <span class="text-ombu-orange block mt-1">Profesional Anda</span>
                </h1>

                <p class="text-gray-600 text-sm md:text-lg mb-10 leading-relaxed max-w-xl font-normal">
                    Bergabunglah dengan program magang resmi Ombudsman RI untuk pengalaman kerja nyata dan integritas tinggi dalam pelayanan publik.
                </p>

                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-start gap-3 sm:gap-6">
                    {{-- Registration Button --}}
                    <a href="{{ route('register') }}" class="w-full sm:w-auto bg-ombu-orange text-white px-6 sm:px-8 py-3.5 sm:py-4 rounded-xl sm:rounded-2xl text-sm font-bold shadow-xl shadow-orange-500/20 hover:bg-ombu-orange-d hover:-translate-y-1 transition-all flex items-center justify-center gap-3 group">
                        <span>Daftar Sekarang</span>
                        <i class="fa-solid fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                    </a>

                    {{-- Secondary Button --}}
                    <a href="#kuota" class="w-full sm:w-auto bg-gray-900/5 backdrop-blur-md border border-gray-200 text-gray-700 px-6 sm:px-8 py-3.5 sm:py-4 rounded-xl sm:rounded-2xl text-sm font-bold hover:bg-gray-900/10 hover:-translate-y-1 transition-all flex items-center justify-center gap-3">
                        Pelajari Selengkapnya
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- 2. Benefits Cards Section --}}
<section class="py-20 bg-white border-t border-gray-50">
    <div class="max-w-6xl mx-auto px-6 sm:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-16">
            
            {{-- Card 1 --}}
            <div class="reveal flex flex-col items-center text-center group">
                <div class="w-20 h-20 bg-blue-50 text-ombu-blue rounded-[2rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform duration-500">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
                <h4 class="text-xl font-semibold text-ombu-dark mb-4">Lingkungan Resmi</h4>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Belajar langsung di instansi negara dengan standar operasional yang profesional dan berintegritas.
                </p>
            </div>
            
            {{-- Card 2 --}}
            <div class="reveal flex flex-col items-center text-center group" style="transition-delay: 100ms;">
                <div class="w-20 h-20 bg-blue-50 text-ombu-blue rounded-[2rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform duration-500">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <h4 class="text-xl font-semibold text-ombu-dark mb-4">Mentor Ahli</h4>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Didampingi oleh Asisten Ombudsman berpengalaman untuk memastikan proses belajar yang maksimal.
                </p>
            </div>
            
            {{-- Card 3 --}}
            <div class="reveal flex flex-col items-center text-center group" style="transition-delay: 200ms;">
                <div class="w-20 h-20 bg-blue-50 text-ombu-blue rounded-[2rem] flex items-center justify-center text-3xl mb-8 group-hover:scale-110 transition-transform duration-500">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <h4 class="text-xl font-semibold text-ombu-dark mb-4">Sertifikat Resmi</h4>
                <p class="text-gray-500 text-sm leading-relaxed">
                    Dapatkan sertifikat kompetensi yang diakui sebagai bukti kontribusi dalam pengawasan pelayanan publik.
                </p>
            </div>

        </div>
    </div>
</section>

{{-- 3. Timeline Section --}}
<section class="py-24 bg-gray-50/50">
    <div class="max-w-6xl mx-auto px-6 sm:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            
            {{-- Bagian Kiri: Teks & Timeline --}}
            <div>
                <div class="mb-12 reveal text-left">
                    <h2 class="text-3xl md:text-4xl font-bold text-ombu-dark mb-4">Alur Pendaftaran</h2>
                    <div class="w-20 h-1 bg-ombu-blue rounded-full"></div>
                    <p class="text-gray-500 mt-4 text-sm leading-relaxed">Ikuti panduan langkah demi langkah berikut ini untuk memulai perjalanan magang Anda bersama Ombudsman RI Jawa Timur.</p>
                </div>

                <div class="relative space-y-8">
                    {{-- Vertical Line Connector --}}
                    <div class="hidden sm:block absolute top-0 left-10 bottom-0 w-0.5 bg-gray-200 z-0"></div>
                    
                    {{-- Step 1 --}}
                    <div class="relative z-10 reveal group flex gap-4 sm:gap-6 items-start">
                        <div class="w-12 h-12 sm:w-20 sm:h-20 bg-white border-2 border-gray-100 rounded-full flex-shrink-0 flex items-center justify-center text-lg sm:text-2xl font-black text-ombu-blue shadow-sm group-hover:border-ombu-blue group-hover:scale-110 transition-all duration-500 relative overflow-hidden">
                            <span class="relative z-10">01</span>
                            <div class="absolute inset-0 bg-ombu-blue/5 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                        </div>
                        <div class="pt-1.5 sm:pt-2">
                            <div class="flex items-center gap-2 mb-1.5 sm:mb-2">
                                <i class="fa-solid fa-user-plus text-ombu-blue text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <h5 class="font-bold text-ombu-dark group-hover:text-ombu-blue transition-colors text-base sm:text-lg">Registrasi Akun</h5>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">Buat akun menggunakan data diri lengkap dan email aktif Anda.</p>
                        </div>
                    </div>
                    
                    {{-- Step 2 --}}
                    <div class="relative z-10 reveal group flex gap-4 sm:gap-6 items-start" style="transition-delay: 100ms;">
                        <div class="w-12 h-12 sm:w-20 sm:h-20 bg-white border-2 border-gray-100 rounded-full flex-shrink-0 flex items-center justify-center text-lg sm:text-2xl font-black text-ombu-blue shadow-sm group-hover:border-ombu-blue group-hover:scale-110 transition-all duration-500 relative overflow-hidden">
                            <span class="relative z-10">02</span>
                            <div class="absolute inset-0 bg-ombu-blue/5 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                        </div>
                        <div class="pt-1.5 sm:pt-2">
                            <div class="flex items-center gap-2 mb-1.5 sm:mb-2">
                                <i class="fa-solid fa-file-lines text-ombu-blue text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <h5 class="font-bold text-ombu-dark group-hover:text-ombu-blue transition-colors text-base sm:text-lg">Lengkapi Profil</h5>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">Unggah berkas yang diperlukan seperti CV, KHS, dan surat pengantar.</p>
                        </div>
                    </div>
                    
                    {{-- Step 3 --}}
                    <div class="relative z-10 reveal group flex gap-4 sm:gap-6 items-start" style="transition-delay: 200ms;">
                        <div class="w-12 h-12 sm:w-20 sm:h-20 bg-white border-2 border-gray-100 rounded-full flex-shrink-0 flex items-center justify-center text-lg sm:text-2xl font-black text-ombu-blue shadow-sm group-hover:border-ombu-blue group-hover:scale-110 transition-all duration-500 relative overflow-hidden">
                            <span class="relative z-10">03</span>
                            <div class="absolute inset-0 bg-ombu-blue/5 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                        </div>
                        <div class="pt-1.5 sm:pt-2">
                            <div class="flex items-center gap-2 mb-1.5 sm:mb-2">
                                <i class="fa-solid fa-magnifying-glass text-ombu-blue text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <h5 class="font-bold text-ombu-dark group-hover:text-ombu-blue transition-colors text-base sm:text-lg">Proses Seleksi</h5>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">Tim kami akan meninjau berkas dan ketersediaan kuota periode magang.</p>
                        </div>
                    </div>
                    
                    {{-- Step 4 --}}
                    <div class="relative z-10 reveal group flex gap-4 sm:gap-6 items-start" style="transition-delay: 300ms;">
                        <div class="w-12 h-12 sm:w-20 sm:h-20 bg-ombu-blue border-2 border-transparent rounded-full flex-shrink-0 flex items-center justify-center text-lg sm:text-2xl font-black text-white shadow-lg shadow-blue-200 group-hover:scale-110 group-hover:rotate-6 transition-all duration-500 relative overflow-hidden">
                            <span class="relative z-10">04</span>
                            <div class="absolute inset-0 bg-white/10 -translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                        </div>
                        <div class="pt-1.5 sm:pt-2">
                            <div class="flex items-center gap-2 mb-1.5 sm:mb-2">
                                <i class="fa-solid fa-graduation-cap text-ombu-blue text-xs opacity-0 group-hover:opacity-100 group-hover:translate-x-1 transition-all"></i>
                                <h5 class="font-bold text-ombu-dark group-hover:text-ombu-blue transition-colors text-base sm:text-lg">Mulai Magang</h5>
                            </div>
                            <p class="text-xs sm:text-sm text-gray-500 leading-relaxed">Dapatkan pengumuman dan mulai perjalanan profesional Anda.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Bagian Kanan: Ilustrasi Alur --}}
            <div class="hidden lg:block reveal relative w-full">
                <div class="relative w-full max-w-lg mx-auto aspect-square flex items-center justify-center">
                    {{-- Soft glow behind SVG --}}
                    <div class="absolute w-72 h-72 bg-ombu-blue/10 rounded-full filter blur-3xl opacity-75"></div>
                    <img src="{{ asset('images/hero2.svg') }}" 
                         alt="Alur Pendaftaran Magang" 
                         class="relative z-10 w-full h-auto max-h-[460px] drop-shadow-2xl">
                </div>
            </div>

        </div>

    </div>
</section>

{{-- 4. Kuota Section --}}
<section class="py-16 md:py-24 bg-slate-50" id="kuota">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        
        <div class="text-center mb-12 reveal">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Informasi Ketersediaan</h2>
            <p class="text-xs text-gray-500 italic">"Cek kuota pendaftaran mahasiswa yang masih tersedia"</p>
        </div>

        @if($periodeAktif->isEmpty())
        <div class="bg-white rounded-2xl p-8 border border-gray-100 text-center reveal">
            <p class="text-gray-500 text-sm">Belum ada periode pendaftaran aktif saat ini.</p>
        </div>
        @else
        <div class="bg-white rounded-2xl overflow-hidden border border-gray-100 reveal">
            <div class="grid lg:grid-cols-12">
                
                {{-- Info Left with Background Image --}}
                <div class="lg:col-span-4 bg-ombu-blue p-8 md:p-10 text-white flex flex-col justify-between relative overflow-hidden min-h-[320px]">
                    {{-- Background Overlay --}}
                    <div class="absolute inset-0 z-0">
                        <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=800" 
                             class="w-full h-full object-cover opacity-30 mix-blend-luminosity">
                        <div class="absolute inset-0 bg-gradient-to-br from-ombu-blue/95 via-ombu-blue/80 to-ombu-dark/90"></div>
                    </div>

                    <div class="relative z-10">
                        <span class="inline-block px-3 py-1 bg-white/10 backdrop-blur-md border border-white/20 rounded-full text-[10px] font-bold uppercase tracking-widest mb-4">Batch Mahasiswa</span>
                        <h3 class="text-2xl font-black mb-3 leading-tight uppercase tracking-tight">Kuota Pendaftaran</h3>
                        <p class="text-white/70 text-xs leading-relaxed">Penerimaan mahasiswa magang untuk seluruh periode aktif saat ini.</p>
                    </div>

                    <div class="relative z-10 mt-12">
                        <div class="flex items-center gap-3">
                            <p class="text-xs text-white/80 font-medium leading-relaxed">
                                Silakan cek total ketersediaan kuota magang di sebelah kanan sebelum melakukan pendaftaran.
                            </p>
                        </div>
                    </div>
                </div>
                
                {{-- Stats Right --}}
                <div class="lg:col-span-8 p-8 md:p-12 flex flex-col justify-between">
                    <div class="space-y-8">
                        @php
                            $total_kuota_all = $periodeAktif->sum('total_kuota');
                            $total_terisi_all = $periodeAktif->sum('total_terisi');
                            $sisa_kuota_all = $periodeAktif->sum('sisa_kuota');
                            $persen_terisi_all = ($total_kuota_all > 0) ? round(($total_terisi_all / $total_kuota_all) * 100, 1) : 0;
                        @endphp
                        <div class="border-b border-gray-100 last:border-0 pb-6 last:pb-0">
                            {{-- Header Batch --}}
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
                                <div>
                                    <h4 class="text-base font-bold text-gray-900 uppercase tracking-tight">Total Kuota Pendaftaran</h4>
                                    <p class="text-[10px] text-gray-400 font-semibold uppercase tracking-wider mt-0.5">
                                        Pembaruan Terkini: <span class="text-gray-600">{{ now()->translatedFormat('d F Y') }}</span>
                                    </p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 bg-blue-50 text-ombu-blue rounded-lg text-[10px] font-black uppercase tracking-wider border border-blue-100/50">
                                        Sisa {{ $sisa_kuota_all }} Slot
                                    </span>
                                    <span class="px-2.5 py-1 bg-slate-50 text-gray-500 rounded-lg text-[10px] font-bold uppercase tracking-wider border border-slate-100">
                                        {{ $total_terisi_all }} / {{ $total_kuota_all }} Terisi
                                    </span>
                                </div>
                            </div>

                            {{-- Progress Bar --}}
                            <div class="space-y-2">
                                <div class="flex justify-between items-center text-[10px] font-bold text-gray-400 uppercase tracking-wider">
                                    <span>Progress Kapasitas Keseluruhan</span>
                                    <span class="text-ombu-blue font-black">{{ $persen_terisi_all }}%</span>
                                </div>
                                <div class="w-full bg-gray-100 h-2.5 rounded-full overflow-hidden">
                                    <div class="bg-ombu-blue h-full transition-all duration-1000" style="width: {{ $persen_terisi_all }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Bottom Action Links --}}
                    <div class="pt-6 border-t border-gray-100 mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-3 sm:gap-4">
                        <a href="{{ route('kuota') }}" class="w-full sm:w-auto justify-center inline-flex items-center gap-2 text-[11px] font-bold text-gray-700 hover:text-ombu-blue hover:border-gray-300 transition-all group uppercase tracking-widest bg-white border border-gray-200 py-3 px-5 rounded-xl shadow-sm">
                            Lihat Seluruh Detail Kuota 
                            <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                        </a>
                        <a href="{{ route('register') }}" class="w-full sm:w-auto justify-center inline-flex items-center gap-2 text-[11px] font-bold text-white transition-all group uppercase tracking-widest bg-ombu-orange hover:bg-ombu-orange-d py-3 px-5 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-0.5">
                            Daftar Sekarang
                            <i class="fa-solid fa-user-plus group-hover:translate-x-1 transition-transform"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>
        @endif

    </div>
</section>

{{-- 5. Pengumuman Section --}}
<section class="py-16 md:py-24 bg-slate-50/50 overflow-hidden border-y border-gray-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        
        <div class="flex items-end justify-between mb-10 reveal">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">Pengumuman Terbaru</h2>
                <p class="text-xs text-gray-500">Berita pendaftaran dan seleksi mahasiswa magang.</p>
            </div>
            
            <div class="flex gap-2">
                <button class="swiper-prev-announce w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-ombu-blue hover:text-white transition-all">
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>
                <button class="swiper-next-announce w-8 h-8 rounded-full border border-gray-200 flex items-center justify-center text-gray-400 hover:bg-ombu-blue hover:text-white transition-all">
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>
            </div>
        </div>

        <div class="swiper-container-announce reveal">
            <div class="swiper-wrapper">
                @foreach($pengumuman as $info)
                <div class="swiper-slide h-auto">
                    <div class="bg-white border border-gray-100 rounded-[28px] overflow-hidden h-full flex flex-col hover:border-ombu-blue transition-all group shadow-sm hover:shadow-md">
                        
                        {{-- Thumbnail --}}
                        <div class="h-48 overflow-hidden relative">
                            <img src="{{ !empty($info->gambar) ? asset($info->gambar) : 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&q=80&w=800' }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                                 alt="{{ $info->judul }}">
                            <div class="absolute top-4 left-4">
                                <span class="px-3 py-1 bg-white/90 backdrop-blur-sm text-[9px] font-bold text-ombu-blue rounded-lg uppercase tracking-widest">
                                    {{ $info->tanggal }}
                                </span>
                            </div>
                        </div>
                        
                        {{-- Body --}}
                        <div class="p-6 flex flex-col flex-grow">
                            <h4 class="text-[17px] font-bold text-gray-900 mb-3 leading-tight">
                                <a href="{{ isset($info->slug) ? route('pengumuman.detail', $info->slug) : '#' }}" class="hover:text-ombu-blue transition-colors">
                                    {{ $info->judul }}
                                </a>
                            </h4>
                            <div class="mt-auto pt-5 border-t border-gray-100/80">
                                <a href="{{ isset($info->slug) ? route('pengumuman.detail', $info->slug) : '#' }}" class="text-[11px] font-bold text-ombu-blue hover:text-ombu-orange transition-all flex items-center justify-between group/link uppercase tracking-widest">
                                    Baca Selengkapnya 
                                    <i class="fa-solid fa-arrow-right-long group-hover/link:translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                @endforeach
            </div>
            
            {{-- Pagination --}}
            <div class="swiper-pagination-announce mt-10 flex justify-center"></div>
        </div>

    </div>
</section>

{{-- 6. FAQ Section --}}
<section class="py-16 md:py-24 bg-white" id="home-faq">
    <div class="max-w-3xl mx-auto px-6 sm:px-8">
        
        <div class="text-center mb-12 md:mb-16 reveal">
            <h2 class="text-3xl md:text-4xl font-black text-ombu-dark mb-4">Pertanyaan Populer</h2>
            <p class="text-gray-500 text-sm">Informasi cepat mengenai program magang Ombudsman RI Jawa Timur.</p>
        </div>

        <div class="space-y-4">
            @foreach($faqs as $index => $faq)
            <div class="bg-slate-50/50 rounded-2xl border border-gray-100 overflow-hidden reveal hover:border-ombu-blue/30 transition-all group">
                <button onclick="toggleHomeFaq({{ $index }})" 
                        class="w-full px-6 py-5 flex items-center justify-between text-left">
                    <h3 class="font-bold text-gray-700 text-sm md:text-base group-hover:text-ombu-blue transition-colors pr-4">{{ $faq->pertanyaan }}</h3>
                    <div class="w-8 h-8 rounded-full bg-white flex items-center justify-center shadow-sm group-hover:bg-blue-50 transition-all flex-shrink-0">
                        <i id="faq-icon-{{ $index }}" class="fa-solid fa-plus text-[10px] text-gray-400 group-hover:text-ombu-blue transition-transform duration-300"></i>
                    </div>
                </button>
                <div id="faq-content-{{ $index }}" class="max-h-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <div class="px-6 pb-6 pt-2 text-xs md:text-sm text-gray-500 leading-relaxed border-t border-white">
                        {{ $faq->jawaban }}
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-12 text-center reveal">
            <p class="text-xs text-gray-400 mb-4">Masih punya pertanyaan lainnya?</p>
            <a href="{{ route('bantuan') }}#faq-section" class="text-xs font-bold text-ombu-blue hover:text-ombu-orange transition-all uppercase tracking-widest border-b-2 border-ombu-blue/10 pb-1">
                Lihat Seluruh FAQ <i class="fa-solid fa-arrow-right-long ml-2"></i>
            </a>
        </div>
    </div>
</section>

{{-- 7. Call to Action (CTA) Section --}}
<section class="py-16 md:py-24 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="bg-ombu-blue rounded-2xl p-8 md:p-12 text-center reveal">
            <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">Segera daftar sebelum kuota penuh</h2>
            <p class="text-blue-100 text-sm mb-8 max-w-xl mx-auto opacity-80">
                Akses transparan, seleksi profesional, dan pengalaman kerja nyata di instansi pemerintah.
            </p>
            <a href="{{ route('register') }}" class="btn-orange text-white px-8 py-3 rounded-lg text-sm font-bold hover:bg-ombu-orange-d transition-all inline-block shadow-lg">
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>

{{-- Scripts --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const swiper = new Swiper('.swiper-container-announce', {
            slidesPerView: 1,
            spaceBetween: 24,
            loop: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
            },
            navigation: {
                nextEl: '.swiper-next-announce',
                prevEl: '.swiper-prev-announce',
            },
            pagination: {
                el: '.swiper-pagination-announce',
                clickable: true,
            },
            breakpoints: {
                640: { slidesPerView: 2 },
                1024: { slidesPerView: 3 },
            }
        });
    });

    function toggleHomeFaq(index) {
        const content = document.getElementById(`faq-content-${index}`);
        const icon = document.getElementById(`faq-icon-${index}`);
        
        // Menutup FAQ lain yang sedang terbuka
        document.querySelectorAll('[id^="faq-content-"]').forEach((el) => {
            if (el.id !== `faq-content-${index}`) {
                el.style.maxHeight = null;
                const otherIconId = el.id.replace('content', 'icon');
                const otherIcon = document.getElementById(otherIconId);
                if (otherIcon) otherIcon.classList.remove('rotate-45');
            }
        });

        if (content.style.maxHeight) {
            content.style.maxHeight = null;
            icon.classList.remove('rotate-45');
        } else {
            content.style.maxHeight = content.scrollHeight + "px";
            icon.classList.add('rotate-45');
        }
    }
</script>
@endpush

@endsection
