@extends('layouts.dashboard')

@section('title', 'Form Pengajuan Magang | Ombudsman RI Jatim')

@section('content')
<div class="max-w-5xl">
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('pendaftaran.index') }}" class="w-8 h-8 rounded-full bg-white flex items-center justify-center text-gray-400 hover:text-ombu-blue border border-slate-100 transition-all">
            <i class="fa-solid fa-arrow-left text-xs"></i>
        </a>
        <div>
            <h1 class="text-xl font-black text-slate-900 tracking-tight">Formulir Pendaftaran Magang</h1>
            <p class="text-slate-400 text-[10px] font-bold uppercase tracking-widest mt-1">Lengkapi dokumen persyaratan sesuai ketentuan</p>
        </div>
    </div>

    {{-- Ringkasan Pilihan --}}
    <div class="bg-white rounded-[2rem] border border-slate-100 p-5 md:p-6 mb-6 flex flex-col md:flex-row md:items-center gap-5 md:gap-10">


        {{-- Batch --}}
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-2xl bg-orange-50 text-ombu-orange flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-calendar-check"></i>
            </div>
            <div>
                <p class="text-[9px] text-slate-400 uppercase font-extrabold tracking-widest mb-1 leading-none">Batch Periode</p>
                <p class="font-bold text-slate-800 text-sm leading-tight">{{ $periode->nama_periode }}</p>
                <p class="text-[9px] text-slate-400 font-medium mt-1 uppercase tracking-tighter">
                    {{ \Carbon\Carbon::parse($periode->tanggal_mulai)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($periode->tanggal_selesai)->translatedFormat('d M Y') }}
                </p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        {{-- Form Input --}}
        <div class="lg:col-span-8">
            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-2xl text-red-800 ring-1 ring-red-100">
                    <div class="flex items-center gap-2 mb-2">
                        <i class="fa-solid fa-triangle-exclamation text-red-600 text-sm"></i>
                        <p class="font-extrabold text-xs">Ada kesalahan pada formulir:</p>
                    </div>
                    <ul class="list-disc list-inside text-[10px] font-medium space-y-0.5 opacity-90">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] border border-slate-100 p-5 md:p-8">
                <form id="applyForm" action="{{ route('pendaftaran.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                    @csrf
                    <input type="hidden" name="periode_id" value="{{ $periode->id }}">

                    {{-- Section: Berkas Persyaratan (Sesuai SOP) --}}
                    <div class="space-y-6">
                        <div class="flex items-center justify-between border-b border-slate-50 pb-4 mb-6">
                            <h3 class="text-base font-bold text-slate-800 tracking-tight">1. Berkas Persyaratan</h3>
                            <span class="px-3 py-1 bg-slate-100 text-slate-500 rounded-full text-[8px] font-bold uppercase tracking-widest">Wajib PDF</span>
                        </div>

                        <div class="bg-blue-50/50 border-l-4 border-ombu-blue rounded-r-2xl p-5 mb-8">
                            <h4 class="text-xs font-bold text-slate-900 mb-2 uppercase tracking-tighter">Ketentuan Dokumen</h4>
                            <ul class="text-[10px] text-slate-500 space-y-2 font-medium leading-relaxed">
                                <li class="flex items-center gap-2"><div class="w-1 h-1 rounded-full bg-ombu-blue"></div> Maksimal <span class="font-bold text-slate-700">5 MB</span> per dokumen.</li>
                                <li class="flex items-center gap-2"><div class="w-1 h-1 rounded-full bg-ombu-blue"></div> Surat pengantar murni dengan <span class="font-bold text-slate-700">Tanda Tangan & Stempel</span>.</li>
                                <li class="flex items-center gap-2"><div class="w-1 h-1 rounded-full bg-ombu-blue"></div> Disarankan hasil scan yang jelas (bukan foto).</li>
                            </ul>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            @foreach([
                                'surat_pengantar' => [
                                    'icon' => 'fa-file-signature', 
                                    'label' => 'Surat Pengantar Kampus',
                                    'desc' => 'Tanda tangan & Stempel resmi.'
                                ],
                                'proposal_magang' => [
                                    'icon' => 'fa-book-open', 
                                    'label' => 'Proposal Rencana Magang',
                                    'desc' => 'Memuat maksud dan tujuan.'
                                ],
                                'cv' => [
                                    'icon' => 'fa-user-tie', 
                                    'label' => 'Curriculum Vitae (CV)',
                                    'desc' => 'Daftar riwayat hidup terbaru.'
                                ],
                                'khs_terakhir' => [
                                    'icon' => 'fa-file-invoice', 
                                    'label' => 'KHS Semester Terakhir',
                                    'desc' => 'Transkrip nilai terbaru.'
                                ],
                            ] as $name => $info)
                            @php
                                $hasTemp = session('temp_files.' . $name);
                            @endphp
                            <div class="group/file flex flex-col p-5 bg-slate-50/50 border border-slate-100 rounded-3xl hover:border-ombu-blue hover:bg-white transition-all duration-300">
                                <div class="flex items-center justify-between mb-3">
                                    <h5 class="text-[11px] font-bold text-slate-800 leading-none">{{ $info['label'] }}</h5>
                                    @if($hasTemp)
                                        <span class="px-2 py-0.5 bg-green-100 text-green-700 rounded-full text-[8px] font-bold uppercase tracking-tight">Selesai</span>
                                    @else
                                        <span class="px-2 py-0.5 bg-slate-200 text-slate-500 rounded-full text-[8px] font-bold uppercase tracking-tight">Kosong</span>
                                    @endif
                                </div>
                                <p class="text-[9px] text-slate-400 font-medium leading-tight mb-5">{{ $info['desc'] }}</p>

                                <div class="relative">
                                    <input type="file" name="{{ $name }}" id="input-{{ $name }}" {{ $hasTemp ? '' : 'required' }} 
                                           onchange="updateFileName(this, 'label-{{ $name }}')"
                                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div class="w-full py-2 px-3 border border-dashed border-slate-300 bg-white rounded-xl flex items-center justify-center gap-2 group-hover/file:border-ombu-blue/50 transition-all">
                                        <i class="fa-solid fa-cloud-arrow-up text-[10px] text-slate-400"></i>
                                        <span id="label-{{ $name }}-text" class="text-[9px] font-bold text-slate-500 uppercase tracking-widest">Pilih Dokumen</span>
                                    </div>
                                    <div id="label-{{ $name }}" class="hidden mt-2 flex items-center gap-1.5 p-2 bg-green-50 rounded-lg border border-green-100 overflow-hidden">
                                        <i class="fa-solid fa-circle-check text-green-500 text-[10px]"></i>
                                        <span class="filename-text text-[9px] font-bold text-green-700 truncate"></span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-3 border-b border-slate-50 pb-4 mb-2">
                            <h3 class="text-base font-bold text-slate-800 tracking-tight">2. Rencana Jadwal</h3>
                        </div>
                        <div class="bg-slate-50 border border-slate-100 p-6 md:p-8 rounded-[2rem]">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-10">
                                <div class="space-y-2">
                                    <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tanggal Mulai Magang</label>
                                    <input type="date" name="tanggal_mulai" required 
                                           class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue outline-none text-xs font-semibold transition-all">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[9px] font-bold text-slate-400 uppercase tracking-widest ml-1">Tanggal Selesai Magang</label>
                                    <input type="date" name="tanggal_selesai" required 
                                           class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-ombu-blue/10 focus:border-ombu-blue outline-none text-xs font-semibold transition-all">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10 flex flex-col items-center">
                        <button type="submit" id="btnSubmit" class="w-full max-w-md bg-ombu-blue text-white font-black py-4 rounded-[1.5rem] hover:bg-blue-700 transform active:scale-95 transition-all shadow-none flex items-center justify-center gap-3 text-sm uppercase tracking-[0.15em]">
                            <span id="btnText">Kirim Pengajuan</span>
                            <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                            <i id="btnIcon" class="fa-solid fa-paper-plane text-[10px] opacity-40"></i>
                        </button>
                        <p class="mt-4 text-[9px] text-slate-400 font-medium">Dengan menekan tombol di atas, Anda menyatakan dokumen yang diunggah adalah sah.</p>
                    </div>
                </form>
            </div>
        </div>

        {{-- Summary Sidebar --}}
        <div class="lg:col-span-4 space-y-4">
            {{-- Form info or quick notes can go here --}}

            <div class="bg-gradient-to-br from-ombu-blue to-blue-700 rounded-[2rem] p-6 text-white relative overflow-hidden group">
                <i class="fa-solid fa-user-shield absolute -right-3 -bottom-3 text-7xl text-white/5 rotate-12 group-hover:scale-110 transition-transform"></i>
                <div class="relative z-10">
                    <h4 class="font-bold text-sm mb-1.5">Informasi Penting</h4>
                    <p class="text-[10px] leading-relaxed text-blue-100/90 font-medium italic">
                        Hasil seleksi administrasi akan diumumkan maksimal 14 hari setelah berkas lengkap.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileName(input, labelId) {
        const label = document.getElementById(labelId);
        const textSpan = label.querySelector('.filename-text');
        const mainLabel = document.getElementById(labelId + '-text');
        
        if (input.files && input.files[0]) {
            const fileName = input.files[0].name;
            textSpan.innerText = fileName.length > 30 ? fileName.substring(0, 27) + '...' : fileName;
            label.classList.remove('hidden');
            if(mainLabel) mainLabel.innerText = "Ganti File";
        } else {
            label.classList.add('hidden');
            if(mainLabel) mainLabel.innerText = "Pilih Dokumen";
        }
    }

    document.getElementById('applyForm').addEventListener('submit', function() {
        const btn = document.getElementById('btnSubmit');
        const text = document.getElementById('btnText');
        const loader = document.getElementById('btnLoader');
        const icon = document.getElementById('btnIcon');
        
        btn.disabled = true;
        btn.classList.add('opacity-80', 'cursor-not-allowed');
        text.innerText = 'Mengirim...';
        loader.classList.remove('hidden');
        icon.classList.add('hidden');
    });
</script>
@endsection
