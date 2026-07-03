@extends('layouts.main')

@section('title', 'Tentang Program Magman | Ombudsman RI Jawa Timur')

@section('content')

{{-- 1. Header --}}
<section class="bg-ombu-blue py-12 md:py-16 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/5 to-transparent pointer-events-none"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">

        <h1 class="text-3xl md:text-4xl font-semibold text-white mb-2 leading-tight">Tentang Program Magang</h1>

    </div>
</section>

{{-- 2. Latar Belakang --}}
<section class="py-12 md:py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div class="reveal">
                <div class="inline-block px-3 py-1 bg-blue-50 text-ombu-blue rounded-lg text-[9px] font-semibold uppercase mb-4 tracking-[0.15em]">Latar Belakang</div>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-6 leading-tight tracking-tight">Membangun Integritas Lewat Partisipasi Muda</h2>
                <p class="text-gray-600 text-sm md:text-base leading-relaxed mb-6 text-justify">
                    Program magang di instansi pemerintah, khususnya di Ombudsman RI, merupakan langkah strategis untuk mendekatkan generasi muda dengan sistem pengawasan pelayanan publik. Kami percaya bahwa transparansi dan akuntabilitas dimulai dari pemahaman mendalam tentang bagaimana birokrasi bekerja.
                </p>
                <p class="text-gray-600 text-sm md:text-base leading-relaxed text-justify">
                    Dengan melibatkan mahasiswa, kami bertujuan untuk meningkatkan kualitas pelayanan publik melalui perspektif baru yang kritis dan inovatif, sekaligus memberikan bekal profesional bagi calon pemimpin masa depan.
                </p>
            </div>
            <div class="reveal">
                <div class="grid grid-cols-2 gap-4">
                    <div class="p-8 bg-slate-50 border border-slate-100 rounded-2xl text-center group hover:bg-white hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500">
                        <i class="fa-solid fa-scale-balanced text-3xl text-ombu-blue mb-4 opacity-80"></i>
                        <h4 class="font-semibold text-gray-900 text-sm mb-1">Integritas</h4>
                        <p class="text-[9px] text-gray-400 font-medium uppercase tracking-widest">Nilai Utama</p>
                    </div>
                    <div class="p-8 bg-slate-50 border border-slate-100 rounded-2xl text-center group hover:bg-white hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500">
                        <i class="fa-solid fa-users-rays text-3xl text-ombu-orange mb-4 opacity-80"></i>
                        <h4 class="font-semibold text-gray-900 text-sm mb-1">Transparansi</h4>
                        <p class="text-[9px] text-gray-400 font-medium uppercase tracking-widest">Visi Bersama</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. Tujuan dan Manfaat --}}
<section class="py-12 md:py-16 bg-slate-50 border-y border-slate-100">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="text-center mb-12 reveal">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Tujuan & Manfaat</h2>
            <p class="text-xs text-gray-500">Apa yang akan Anda dapatkan selama program magang berlangsung.</p>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500 reveal group">
                <div class="w-12 h-12 bg-blue-50 text-ombu-blue rounded-xl flex items-center justify-center text-xl mb-6 group-hover:bg-ombu-blue group-hover:text-white transition-all duration-500">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-3 text-lg leading-tight">Pengalaman Kerja Nyata</h4>
                <p class="text-[13px] text-gray-500 leading-relaxed font-normal">Mempelajari ritme kerja instansi pemerintah dan terlibat dalam agenda harian staf profesional.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500 reveal group" style="transition-delay: 100ms;">
                <div class="w-12 h-12 bg-orange-50 text-ombu-orange rounded-xl flex items-center justify-center text-xl mb-6 group-hover:bg-ombu-orange group-hover:text-white transition-all duration-500">
                    <i class="fa-solid fa-book-open"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-3 text-lg leading-tight">Sistem Pelayanan Publik</h4>
                <p class="text-[13px] text-gray-500 leading-relaxed font-normal">Memahami mekanisme pengawasan pelayanan publik dan tindak lanjut maladministrasi secara utuh.</p>
            </div>
            <div class="bg-white p-8 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:shadow-blue-900/5 transition-all duration-500 reveal group" style="transition-delay: 200ms;">
                <div class="w-12 h-12 bg-green-50 text-green-600 rounded-xl flex items-center justify-center text-xl mb-6 group-hover:bg-green-600 group-hover:text-white transition-all duration-500">
                    <i class="fa-solid fa-up-long"></i>
                </div>
                <h4 class="font-semibold text-gray-900 mb-3 text-lg leading-tight">Pengembangan Skill</h4>
                <p class="text-[13px] text-gray-500 leading-relaxed font-normal">Mengasah kemampuan interpersonal, analisis laporan, dan teknis selama magang berlangsung.</p>
            </div>
        </div>
    </div>
</section>

{{-- 4. Instansi Penyelenggara --}}
<section class="py-12 md:py-16 bg-white overflow-hidden">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="bg-ombu-blue rounded-2xl p-8 md:p-12 relative overflow-hidden reveal">
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>
            <div class="relative z-10 grid lg:grid-cols-3 gap-10 items-center">
                <div class="lg:col-span-1">
                    <div class="bg-white p-4 rounded-xl w-fit mb-6 mx-auto lg:mx-0">
                        <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" alt="Logo Ombudsman RI" class="h-14 w-auto">
                    </div>
                </div>
                <div class="lg:col-span-2 text-white text-center lg:text-left">
                    <h3 class="text-xl md:text-2xl font-bold mb-4">Mengenal Ombudsman RI</h3>
                    <p class="text-blue-100 text-sm leading-relaxed mb-4 text-justify">
                        Ombudsman Republik Indonesia adalah Lembaga Negara yang mempunyai kewenangan mengawasi Penyelenggaraan Pelayanan Publik baik yang diselenggarakan oleh penyelenggara Negara dan pemerintahan.
                    </p>
                    <p class="text-blue-100 text-sm leading-relaxed text-justify">
                        Perwakilan Provinsi Jawa Timur hadir di tengah masyarakat Jatim untuk menjamin hak-hak masyarakat dalam mendapatkan pelayanan publik yang bermartabat terpenuhi dengan baik.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
