@extends('layouts.dashboard')

@section('title', 'Profil Saya | Ombudsman RI Jawa Timur')

@section('content')

<div class="max-w-5xl mx-auto">
    {{-- Header --}}
    <div class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6 text-center md:text-left min-h-[64px] dash-reveal">
        <div>
            <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight">Profil Saya</h1>
            <p class="text-gray-400 text-[10px] font-bold uppercase tracking-widest mt-1">Kelola data diri untuk keperluan magang</p>
        </div>
    </div>

@if(session('success'))
<div class="mb-8 p-5 bg-green-50/50 border-l-4 border-green-500 rounded-2xl flex items-center gap-4">
    <div class="w-9 h-9 bg-green-500 text-white rounded-xl flex items-center justify-center flex-shrink-0 text-xs">
        <i class="fa-solid fa-check"></i>
    </div>
    <div>
        <p class="text-xs font-black text-green-800 uppercase tracking-widest">Berhasil!</p>
        <p class="text-[10px] text-green-700 font-medium opacity-80 mt-0.5">{{ session('success') }}</p>
    </div>
</div>
@endif

@if($errors->any())
<div class="mb-8 p-5 bg-red-50/50 border-l-4 border-red-500 rounded-2xl">
    <p class="text-[10px] font-black text-red-800 uppercase tracking-widest mb-2 leading-none">Ada Kesalahan:</p>
    <ul class="list-disc list-inside text-[10px] text-red-700 font-medium space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid lg:grid-cols-12 gap-8">

    {{-- Left: Identity Card --}}
    <div class="lg:col-span-4 space-y-6">

        {{-- Avatar Card --}}
        <div class="bg-white rounded-[2rem] border border-slate-100 p-8 text-center dash-reveal">
            @php
                $initials = collect(explode(' ', $pengguna->nama))->map(fn($v) => substr($v, 0, 1))->take(2)->join('');
                $profil = $pengguna->profil;
            @endphp
            {{-- Avatar --}}
            @if($profil && $profil->foto)
                <div class="w-32 h-32 rounded-full mx-auto mb-6 border-4 border-gray-50 shadow-sm overflow-hidden">
                    <img src="{{ asset($profil->foto) }}" class="w-full h-full object-cover">
                </div>
            @else
                <div class="w-32 h-32 bg-blue-50 text-ombu-blue rounded-full flex items-center justify-center text-3xl font-bold mx-auto mb-6 border-4 border-blue-50 shadow-sm uppercase">
                    {{ strtoupper($initials) }}
                </div>
            @endif

            <h2 class="text-base font-black text-slate-900 tracking-tight mb-1">{{ $pengguna->nama }}</h2>
            <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest mb-1">{{ $pengguna->email }}</p>
            <p class="text-[9px] font-bold text-ombu-blue/60 uppercase tracking-widest mt-4">Anggota Magang</p>
        </div>

            {{-- Status Kelengkapan --}}
            @php
                $fields = ['nim', 'kampus', 'prodi', 'semester', 'no_hp', 'foto'];
                $filled = $profil ? collect($fields)->filter(fn($f) => !empty($profil->$f))->count() : 0;
                $pct = round(($filled / count($fields)) * 100);
            @endphp
            <div class="bg-slate-50 rounded-2xl p-4 border border-slate-100 dash-reveal">
                <div class="flex justify-between items-center mb-2">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Kelengkapan Profil</p>
                    <p class="text-[9px] font-black {{ $pct == 100 ? 'text-green-600' : 'text-amber-600' }}">{{ $pct }}%</p>
                </div>
                <div class="w-full bg-slate-200 h-1.5 rounded-full overflow-hidden">
                    <div class="h-full rounded-full transition-all {{ $pct == 100 ? 'bg-green-500' : 'bg-amber-400' }}" style="width: {{ $pct }}%"></div>
                </div>
            </div>



    </div>

    <div class="lg:col-span-8 dash-reveal">
        <div class="bg-white rounded-[2rem] border border-slate-100 overflow-hidden">
            <div class="p-8 border-b border-slate-50 bg-slate-50/20">
                <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Data Diri Mahasiswa</h3>
            </div>

            <div class="p-8 md:p-10">
                <form action="{{ route('profil.simpan') }}" method="POST" id="formProfil" enctype="multipart/form-data">
                    @csrf

                    {{-- Foto Profil --}}
                    <div class="mb-10">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                             Identitas Foto
                        </p>
                        <div class="flex items-center gap-8">
                            <div id="editPhotoPreview" class="w-20 h-20 rounded-full bg-slate-50 border border-slate-200 flex items-center justify-center overflow-hidden">
                                @if($profil && $profil->foto)
                                    <img src="{{ asset($profil->foto) }}" class="w-full h-full object-cover">
                                @else
                                    <i class="fa-solid fa-camera text-xl text-slate-200"></i>
                                @endif
                            </div>
                            <div class="space-y-3">
                                <input type="file" name="foto" id="editFotoInput" accept="image/*" class="hidden">
                                <button type="button" onclick="document.getElementById('editFotoInput').click()" class="bg-slate-100 text-slate-600 border border-slate-200 px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest hover:bg-slate-200 transition-all">Ganti Foto</button>
                                <p class="text-[9px] text-slate-400 font-medium italic">Format: JPG, PNG, JPEG (Maks. 2MB)</p>
                            </div>
                        </div>
                    </div>

                    {{-- Info Akun (Readonly) --}}
                    <div class="mb-10">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                             Konfigurasi Akun
                        </p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                                <input type="text" value="{{ $pengguna->nama }}" readonly
                                       class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-2xl text-xs text-slate-400 cursor-not-allowed font-bold">
                            </div>
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Alamat Email</label>
                                <input type="text" value="{{ $pengguna->email }}" readonly
                                       class="w-full px-5 py-3 bg-slate-50 border border-slate-100 rounded-2xl text-xs text-slate-400 cursor-not-allowed font-bold">
                            </div>
                        </div>
                    </div>

                    {{-- Data Akademik --}}
                    <div class="mb-10">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                             Latar Belakang Pendidikan
                        </p>
                        <div class="space-y-6">
                            <div class="space-y-2">
                                <label for="nim" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">NIM / Nomor Induk Mahasiswa</label>
                                <input type="text" id="nim" name="nim" required
                                       value="{{ old('nim', $profil->nim ?? '') }}"
                                       class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-xs focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue outline-none transition-all font-bold"
                                       placeholder="2108...">
                            </div>

                            <div class="space-y-2">
                                <label for="universitas" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Asal Universitas / Kampus</label>
                                <input type="text" id="universitas" name="universitas" required
                                       value="{{ old('universitas', $profil->kampus ?? '') }}"
                                       class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-xs focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue outline-none transition-all font-bold">
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="prodi" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Program Studi</label>
                                    <input type="text" id="prodi" name="prodi" required
                                           value="{{ old('prodi', $profil->prodi ?? '') }}"
                                           class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-xs focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue outline-none transition-all font-bold">
                                </div>
                                <div class="space-y-2">
                                    <label for="semester" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Semester Aktif</label>
                                    <select name="semester" id="semester" required
                                            class="w-full px-5 py-3 bg-white border border-slate-200 rounded-2xl text-xs focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue outline-none transition-all appearance-none cursor-pointer font-bold">
                                        <option value="" disabled {{ !($profil->semester ?? null) ? 'selected' : '' }}>Pilih semester...</option>
                                        @for($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}" {{ old('semester', $profil->semester ?? '') == $i ? 'selected' : '' }}>
                                                Semester {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Kontak --}}
                    <div class="mb-12">
                        <p class="text-[10px] font-black text-slate-300 uppercase tracking-[0.2em] mb-6 flex items-center gap-3">
                             Saluran Komunikasi
                        </p>
                        <div class="space-y-2">
                            <label for="no_hp" class="text-[10px] font-black text-slate-400 uppercase tracking-widest ml-1">Nomor WhatsApp</label>
                            <div class="relative group">
                                <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none text-slate-400 text-xs font-black border-r border-slate-100 pr-4 my-3">+62</div>
                                <input type="tel" id="no_hp" name="no_hp" required
                                       value="{{ old('no_hp', $profil->no_hp ?? '') }}"
                                       class="w-full pl-24 pr-5 py-3 bg-white border border-slate-200 rounded-2xl text-xs focus:ring-4 focus:ring-ombu-blue/5 focus:border-ombu-blue outline-none transition-all font-bold"
                                       placeholder="8XXXXXXXX">
                            </div>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="submit" id="btnSave" class="flex-grow bg-ombu-blue text-white py-4 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-700 transition-all flex items-center justify-center gap-3">
                            <span id="btnText">Simpan Perubahan</span>
                            <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                        </button>
                        <a href="{{ route('dashboard') }}" class="px-8 py-4 rounded-2xl border border-slate-200 text-[10px] font-black text-slate-400 uppercase tracking-widest hover:bg-slate-50 transition-all text-center">
                            Kembali
                        </a>
                    </div>

                    <p class="text-center text-[10px] text-slate-400 font-medium mt-6">
                        <i class="fa-solid fa-shield-halved mr-1 opacity-50"></i> 
                        Data Anda tersimpan aman sesuai kebijakan privasi Ombudsman RI Jawa Timur.
                    </p>
                </form>
            </div>
        </div>
    </div>

</div>

<script>
    document.getElementById('editFotoInput').addEventListener('change', function(e) {
        const preview = document.getElementById('editPhotoPreview');
        const file = e.target.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB
        
        if (file) {
            if (file.size > maxSize) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Maksimal ukuran foto adalah 2MB.',
                    confirmButtonColor: '#0E5EA8',
                    confirmButtonText: 'Mengerti'
                });
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
                preview.classList.remove('border-dashed');
            }
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('formProfil').addEventListener('submit', function() {
        const btn = document.getElementById('btnSave');
        const icon = document.getElementById('btnIcon');
        const text = document.getElementById('btnText');
        const loader = document.getElementById('btnLoader');

        btn.disabled = true;
        btn.classList.add('opacity-70', 'cursor-not-allowed');
        icon.classList.add('hidden');
        text.innerText = 'Menyimpan...';
        loader.classList.remove('hidden');
    });
</script>

</div>
@endsection
