@extends('layouts.main')

@section('title', 'Panduan & SOP Penerimaan Magang | Ombudsman RI Jawa Timur')

@section('content')

{{-- Header --}}
<section class="bg-ombu-blue py-12 md:py-16 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-white/5 to-transparent pointer-events-none"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 relative z-10 text-center">
        <h1 class="text-3xl md:text-4xl font-semibold text-white mb-2 leading-tight">SOP Penerimaan Magang</h1>
    </div>
</section>

{{-- Content --}}
<section class="py-12 md:py-16 bg-slate-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        {{-- Alur Pendaftaran --}}
        <div class="mb-16 reveal">
            <div class="text-center mb-10">
                <span class="inline-block px-3 py-1 bg-blue-100 text-ombu-blue text-[10px] font-bold uppercase tracking-wider rounded-full mb-3">Langkah-langkah</span>
                <h2 class="text-2xl md:text-3xl font-bold text-gray-900 mb-2">Alur Pendaftaran Magang</h2>
                <p class="text-xs text-gray-500">Ikuti tahapan berikut secara berurutan untuk proses pendaftaran yang lancar.</p>
            </div>

            <div class="relative">
                {{-- Line (Desktop) --}}
                <div class="hidden lg:block absolute top-10 left-[10%] w-[80%] h-0.5 bg-gray-200"></div>
                
                <div class="grid lg:grid-cols-5 gap-6 relative z-10">
                    
                    {{-- Step 1 --}}
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-white border-4 border-slate-50 rounded-full shadow-lg flex items-center justify-center text-2xl text-ombu-blue mb-6 relative transition-transform hover:scale-110">
                            <i class="fa-solid fa-user-plus"></i>
                            <span class="absolute -top-2 -right-2 w-7 h-7 bg-ombu-blue text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">1</span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm mb-2">Mendaftar Akun</h4>
                        <p class="text-[11px] text-gray-500 leading-relaxed px-2">Buat akun pendaftar dengan mengisi data diri lengkap.</p>
                    </div>

                    {{-- Step 2 --}}
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-white border-4 border-slate-50 rounded-full shadow-lg flex items-center justify-center text-2xl text-ombu-orange mb-6 relative transition-transform hover:scale-110">
                            <i class="fa-solid fa-calendar-days"></i>
                            <span class="absolute -top-2 -right-2 w-7 h-7 bg-ombu-orange text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">2</span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm mb-2">Pilih Periode</h4>
                        <p class="text-[11px] text-gray-500 leading-relaxed px-2">Memilih tanggal dan durasi pelaksanaan magang.</p>
                    </div>

                    {{-- Step 3 --}}
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-white border-4 border-slate-50 rounded-full shadow-lg flex items-center justify-center text-2xl text-purple-600 mb-6 relative transition-transform hover:scale-110">
                            <i class="fa-solid fa-cloud-arrow-up"></i>
                            <span class="absolute -top-2 -right-2 w-7 h-7 bg-purple-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">3</span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm mb-2">Unggah Dokumen</h4>
                        <p class="text-[11px] text-gray-500 leading-relaxed px-2">Mengunggah seluruh berkas persyaratan yang diminta.</p>
                    </div>

                    {{-- Step 4 --}}
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-white border-4 border-slate-50 rounded-full shadow-lg flex items-center justify-center text-2xl text-blue-500 mb-6 relative transition-transform hover:scale-110">
                            <i class="fa-solid fa-magnifying-glass-chart"></i>
                            <span class="absolute -top-2 -right-2 w-7 h-7 bg-blue-500 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">4</span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm mb-2">Verifikasi Admin</h4>
                        <p class="text-[11px] text-gray-500 leading-relaxed px-2">Proses pengecekan kelengkapan dokumen oleh admin.</p>
                    </div>

                    {{-- Step 5 --}}
                    <div class="flex flex-col items-center text-center">
                        <div class="w-20 h-20 bg-white border-4 border-slate-50 rounded-full shadow-lg flex items-center justify-center text-2xl text-green-600 mb-6 relative transition-transform hover:scale-110">
                            <i class="fa-solid fa-envelope-circle-check"></i>
                            <span class="absolute -top-2 -right-2 w-7 h-7 bg-green-600 text-white text-[10px] font-bold rounded-full flex items-center justify-center border-2 border-white">5</span>
                        </div>
                        <h4 class="font-bold text-gray-900 text-sm mb-2">Hasil Seleksi</h4>
                        <p class="text-[11px] text-gray-500 leading-relaxed px-2">Menunggu konfirmasi penerimaan atau penolakan.</p>
                    </div>

                </div>
            </div>
        </div>

        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            
            {{-- Persyaratan --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden reveal">
                <button onclick="toggleRequirements()" class="w-full text-left focus:outline-none group">
                    <div class="p-8 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-blue-50 text-ombu-blue rounded-xl flex items-center justify-center text-xl group-hover:bg-ombu-blue group-hover:text-white transition-all">
                                <i class="fa-solid fa-list-check"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-900">Persyaratan Magang</h3>
                                <p class="text-xs text-gray-500">Dokumen wajib yang harus disiapkan.</p>
                            </div>
                        </div>
                        <i id="req-icon" class="fa-solid fa-chevron-down text-gray-400 text-xs transition-transform duration-300"></i>
                    </div>
                </button>
                
                <div id="req-content" class="max-h-0 overflow-hidden transition-all duration-500 ease-in-out">
                    <div class="px-8 pb-8 pt-2 border-t border-gray-50">
                        <ul class="space-y-4">
                            <li class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-dashed border-gray-200">
                                <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-semibold">Surat Pengantar dari Kampus</span>
                            </li>
                            <li class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-dashed border-gray-200">
                                <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-semibold">Proposal Magang</span>
                            </li>
                            <li class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-dashed border-gray-200">
                                <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-semibold">CV (Curriculum Vitae)</span>
                            </li>
                            <li class="flex items-center gap-4 p-4 bg-slate-50 rounded-xl border border-dashed border-gray-200">
                                <div class="w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fa-solid fa-check text-xs"></i>
                                </div>
                                <span class="text-sm text-gray-700 font-semibold">Kartu Hasil Studi (KHS) Terakhir</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            {{-- Info Tambahan --}}
            <div class="space-y-6 reveal">
                {{-- Biaya --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 flex items-center justify-between overflow-hidden relative">
                    <div class="relative z-10">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Biaya Pendaftaran</p>
                        <h3 class="text-2xl font-extrabold text-gray-900">GRATIS</h3>
                        <p class="text-xs text-gray-500 mt-1">Tidak dipungut biaya apapun selama proses.</p>
                    </div>
                    <div class="bg-green-100 text-green-600 px-4 py-2 rounded-full font-bold text-sm relative z-10">
                        FREE
                    </div>
                    <i class="fa-solid fa-hand-holding-dollar absolute -bottom-4 -right-4 text-8xl text-gray-50 opacity-10"></i>
                </div>

                {{-- Waktu Proses --}}
                <div class="bg-ombu-blue rounded-2xl shadow-lg p-8 text-white relative overflow-hidden">
                    <div class="relative z-10">
                        <div class="flex items-center gap-3 mb-4">
                            <i class="fa-solid fa-clock-rotate-left text-xl text-blue-200"></i>
                            <h3 class="text-lg font-bold">Waktu Proses Seleksi</h3>
                        </div>
                        <p class="text-blue-100 text-sm leading-relaxed">
                            Hasil seleksi akan diumumkan maksimal <span class="font-bold text-white underline decoration-ombu-orange decoration-2 underline-offset-4">14 hari kerja</span> setelah seluruh dokumen dinyatakan lengkap dan sudah terverifikasi oleh admin.
                        </p>
                    </div>
                    <div class="absolute top-0 right-0 w-32 h-32 bg-white/5 rounded-full -mr-16 -mt-16"></div>
                </div>

                {{-- Catatan --}}
                <div class="bg-orange-50 rounded-2xl border border-orange-100 p-6 flex gap-4">
                    <i class="fa-solid fa-circle-info text-ombu-orange text-xl mt-1"></i>
                    <div>
                        <h4 class="text-sm font-bold text-gray-900 mb-1">Informasi Penting</h4>
                        <p class="text-xs text-gray-600 leading-relaxed">
                            Pastikan dokumen yang diunggah dalam format PDF dengan kualitas yang jelas (dapat terbaca) untuk mempercepat proses verifikasi.
                        </p>
                    </div>
                </div>
            </div>

        </div>


    </div>
</section>

@push('scripts')
<script>
    function toggleRequirements() {
        const content = document.getElementById('req-content');
        const icon = document.getElementById('req-icon');
        
        if (content.style.maxHeight) {
            content.style.maxHeight = null;
            icon.classList.remove('rotate-180');
        } else {
            content.style.maxHeight = content.scrollHeight + "px";
            icon.classList.add('rotate-180');
        }
    }
</script>
@endpush

@endsection
