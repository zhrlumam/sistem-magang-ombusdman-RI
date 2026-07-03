<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lengkapi Profil | Ombudsman RI Jawa Timur</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { 
                        sans: ['Inter', 'sans-serif'],
                        display: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        'ombu-blue': '#0E5EA8',
                        'ombu-orange': '#F4831F',
                        'ombu-dark': '#062B4D',
                        ombu: {
                            blue: '#0E5EA8',
                            orange: '#F4831F',
                            dark: '#062B4D',
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="{{ asset('css/simagang.css') }}">
</head>
<body class="bg-slate-50 min-h-screen py-12 px-4">

    <div class="max-w-3xl mx-auto">
        
        {{-- Progress Header --}}
        <div class="flex items-center justify-center mb-10 gap-4">
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-ombu-blue text-white flex items-center justify-center font-bold text-sm shadow-lg shadow-blue-100 ring-4 ring-white"><i class="fa-solid fa-check"></i></div>
                <span class="text-[10px] font-bold text-ombu-blue mt-2 uppercase tracking-widest">Akun</span>
            </div>
            <div class="w-12 h-0.5 bg-ombu-blue/20 -mt-5"></div>
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-ombu-orange text-white flex items-center justify-center font-bold text-sm shadow-lg shadow-orange-100 ring-4 ring-white">2</div>
                <span class="text-[10px] font-bold text-ombu-orange mt-2 uppercase tracking-widest">Profil</span>
            </div>
            <div class="w-12 h-0.5 bg-gray-200 -mt-5"></div>
            <div class="flex flex-col items-center">
                <div class="w-10 h-10 rounded-full bg-white text-gray-300 flex items-center justify-center font-bold text-sm border border-gray-100 shadow-sm ring-4 ring-white">3</div>
                <span class="text-[10px] font-bold text-gray-300 mt-2 uppercase tracking-widest opacity-50">Selesai</span>
            </div>
        </div>

        <div class="bg-white rounded-[32px] shadow-xl border border-gray-100 overflow-hidden">
            <div class="p-8 md:p-12 lg:p-14">
                
                <div class="mb-10 text-center">
                    <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" alt="Logo" class="h-10 mx-auto mb-6">
                    <h1 class="text-2xl md:text-3xl font-semibold text-ombu-dark tracking-tight mb-3">Lengkapi Profil Mahasiswa</h1>
                    <p class="text-gray-500 text-sm max-w-sm mx-auto leading-relaxed">Satu langkah lagi untuk menyelesaikan pendaftaran akun Anda.</p>
                </div>

                @if(session('info'))
                    <div class="mb-8 bg-blue-50 border-l-4 border-ombu-blue p-4 rounded-xl flex items-center">
                        <i class="fa-solid fa-circle-info text-ombu-blue mr-3"></i>
                        <p class="text-ombu-blue text-xs font-bold">{{ session('info') }}</p>
                    </div>
                @endif

                <form id="profileForm" action="{{ route('profil.simpan') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    {{-- Foto Profil Section --}}
                    <div class="flex flex-col items-center mb-8">
                        <div class="relative group cursor-pointer">
                            <div id="photoPreview" class="w-28 h-28 rounded-full bg-slate-50 border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden transition-all group-hover:border-ombu-blue">
                                <i class="fa-solid fa-camera text-2xl text-gray-300 transition-all group-hover:text-ombu-blue"></i>
                            </div>
                            <input type="file" name="foto" id="fotoInput" accept="image/*" class="hidden">
                            <label for="fotoInput" class="absolute bottom-0 right-0 w-8 h-8 bg-ombu-blue text-white rounded-full flex items-center justify-center shadow-lg cursor-pointer hover:bg-ombu-dark transition-all">
                                <i class="fa-solid fa-plus text-xs"></i>
                            </label>
                        </div>
                        <p class="text-[10px] font-bold text-gray-400 mt-3 uppercase tracking-widest">Foto Formal (Maks. 2MB)</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                            <input type="text" value="{{ $pengguna->nama }}" readonly
                                   class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm text-gray-400 cursor-not-allowed">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Alamat Email</label>
                            <input type="text" value="{{ $pengguna->email }}" readonly
                                   class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm text-gray-400 cursor-not-allowed">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="nim" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">NIM / Nomor Induk Mahasiswa</label>
                        <input type="text" id="nim" name="nim" required value="{{ old('nim') }}"
                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue focus:bg-white transition-all"
                               placeholder="Contoh: 21081010150">
                    </div>

                    <div class="space-y-2">
                        <label for="universitas" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Asal Universitas / Kampus</label>
                        <input type="text" id="universitas" name="universitas" required value="{{ old('universitas') }}"
                               class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue focus:bg-white transition-all"
                               placeholder="Nama universitas lengkap (bukan singkatan)">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-2">
                            <label for="prodi" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Program Studi</label>
                            <input type="text" id="prodi" name="prodi" required value="{{ old('prodi') }}"
                                   class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue focus:bg-white transition-all"
                                   placeholder="Contoh: Ilmu Hukum">
                        </div>
                        <div class="space-y-2">
                            <label for="semester" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Semester Saat Ini</label>
                            <select name="semester" id="semester" required
                                    class="w-full px-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue focus:bg-white transition-all appearance-none cursor-pointer">
                                <option value="" disabled selected>Pilih Semester</option>
                                @for($i=1; $i<=10; $i++)
                                    <option value="{{ $i }}" {{ old('semester') == $i ? 'selected' : '' }}>Semester {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="whatsapp" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Nomor WhatsApp Aktif</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-5 pointer-events-none text-gray-400 text-sm font-bold border-r pr-3 my-3">+62</div>
                            <input type="tel" id="whatsapp" name="no_hp" required value="{{ old('no_hp') }}"
                                   class="w-full pl-20 pr-5 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue focus:bg-white transition-all"
                                   placeholder="8XXXXXXXXXX">
                        </div>
                    </div>

                    <button type="submit" id="btnSave" class="w-full bg-ombu-orange text-white py-4 rounded-2xl text-sm font-bold hover:bg-orange-600 transition-all mt-8 flex items-center justify-center gap-2">
                        <span id="btnText">Simpan & Selesaikan Pendaftaran</span>
                        <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                    </button>
                    
                    <p class="text-center text-[10px] text-gray-400 font-medium">
                        <i class="fa-solid fa-shield-halved mr-1"></i> Data Anda tersimpan secara aman sesuai kebijakan privasi Ombudsman RI.
                    </p>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('fotoInput').addEventListener('change', function(e) {
            const preview = document.getElementById('photoPreview');
            const file = e.target.files[0];
            const maxSize = 2 * 1024 * 1024; // 2MB
            
            if (file) {
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Ukuran File Terlalu Besar',
                        text: 'Maksimal ukuran foto adalah 2MB. Silakan pilih foto lain.',
                        confirmButtonColor: '#0E5EA8',
                        confirmButtonText: 'Mengerti'
                    });
                    this.value = ''; // Reset input
                    preview.innerHTML = '<i class="fa-solid fa-camera text-2xl text-gray-300 transition-all group-hover:text-ombu-blue"></i>';
                    preview.classList.add('border-dashed');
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

        document.getElementById('profileForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnSave');
            const text = document.getElementById('btnText');
            const loader = document.getElementById('btnLoader');
            
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed', 'shadow-none');
            text.innerText = 'Menyimpan Data...';
            loader.classList.remove('hidden');
        });
    </script>

</body>
</html>
