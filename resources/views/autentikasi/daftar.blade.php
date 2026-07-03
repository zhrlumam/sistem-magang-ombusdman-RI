<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim Ombudsman RI</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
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
<body class="bg-slate-50 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-5xl w-full bg-white rounded-[32px] shadow-xl overflow-hidden flex flex-col md:flex-row min-h-[600px] border border-gray-100">
        
        {{-- Left Side: Form --}}
        <div class="w-full md:w-1/2 p-8 md:p-12 lg:p-16 flex flex-col justify-center relative bg-white">
            
            <div class="mb-8 text-left">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" alt="Logo" class="h-8">
                    <div class="h-6 w-px bg-gray-200"></div>
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Portal Magang</span>
                </div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mb-1">Buat Akun Baru</h1>
                <p class="text-gray-400 text-xs font-medium">Bergabunglah dalam pengawasan pelayanan publik.</p>
            </div>
            
            {{-- Alerts --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-3 rounded-lg flex items-center">
                    <i class="fa-solid fa-circle-check text-green-500 mr-3 text-sm"></i>
                    <p class="text-green-700 text-[11px] font-bold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-3 rounded-lg">
                    <div class="flex items-center mb-1">
                        <i class="fa-solid fa-circle-exclamation text-red-500 mr-3 text-sm"></i>
                        <p class="text-red-700 text-[11px] font-bold">Terjadi Kesalahan</p>
                    </div>
                    @if($errors->any())
                        <p class="text-[10px] text-red-600 ml-7">{{ $errors->first() }}</p>
                    @endif
                </div>
            @endif

            {{-- Manual Registration Form --}}
            <form id="registerForm" action="{{ route('register') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label for="nama" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                           class="w-full px-5 py-3 bg-gray-50 border @error('nama') border-red-200 @else border-gray-100 @enderror rounded-xl text-sm focus:outline-none focus:border-ombu-blue transition-all"
                           placeholder="Nama sesuai KTM">
                </div>

                <div class="space-y-1">
                    <label for="email" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-5 py-3 bg-gray-50 border @error('email') border-red-200 @else border-gray-100 @enderror rounded-xl text-sm focus:outline-none focus:border-ombu-blue transition-all"
                           placeholder="nama@kampus.ac.id">
                </div>

                <div class="space-y-1">
                    <label for="password" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Password</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-5 pr-12 py-3 bg-gray-50 border @error('password') border-red-200 @else border-gray-100 @enderror rounded-xl text-sm focus:outline-none focus:border-ombu-blue transition-all"
                               placeholder="Min. 8 karakter">
                        <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-300 hover:text-ombu-blue">
                            <i id="eye-icon" class="fa-solid fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="pt-1">
                    <label class="flex items-center gap-2 cursor-pointer group">
                        <input type="checkbox" required class="w-3.5 h-3.5 rounded border-gray-300 text-ombu-blue focus:ring-ombu-blue">
                        <span class="text-[10px] text-gray-400 font-medium">Saya setuju dengan <a href="#" class="text-ombu-blue font-bold">Ketentuan Magang</a>.</span>
                    </label>
                </div>

                <button type="submit" id="btnSubmit" class="w-full bg-ombu-blue text-white py-3.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-100 hover:bg-ombu-blue-d transition-all mt-4 flex items-center justify-center gap-2">
                    <span id="btnText">Daftar Akun</span>
                    <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                </button>
            </form>

            <p class="text-xs text-center text-gray-400 mt-8 font-medium">
                Sudah punya akun? <a href="{{ route('login') }}" class="text-ombu-blue font-bold">Masuk Sekarang</a>
            </p>

            <div class="mt-10 pt-6 border-t border-gray-50">
                <a href="/" class="text-gray-300 hover:text-ombu-blue transition-colors text-[10px] font-bold uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Beranda
                </a>
            </div>
        </div>

        {{-- Right Side: Light Sidebar --}}
        <div class="hidden md:flex w-1/2 bg-ombu-blue relative overflow-hidden p-12 flex-col justify-center text-white">
            <div class="absolute inset-0 bg-ombu-blue-d opacity-20 group-hover:opacity-30 transition-opacity"></div>
            <div class="absolute inset-0 bg-gradient-to-br from-ombu-blue/40 to-transparent"></div>
            
            <div class="relative z-10">
                <span class="inline-block px-3 py-1 bg-white/10 rounded-full text-[9px] font-bold uppercase tracking-widest mb-6 border border-white/10">Ombudsman RI Jatim</span>
                <h2 class="text-3xl font-bold leading-tight mb-4">Mari Berkontribusi Mengawal <span class="text-ombu-orange">Pelayanan Publik</span></h2>
                <p class="text-blue-100 text-sm opacity-70 leading-relaxed font-medium">
                    Platform digital untuk mempermudah pendaftaran dan transparansi penerimaan mahasiswa magang di Jawa Timur.
                </p>
                
                <div class="mt-12 flex items-center gap-6">
                    <div class="text-center">
                        <p class="text-xl font-bold">150+</p>
                        <p class="text-[9px] text-blue-200 font-bold uppercase tracking-tighter">Alumni</p>
                    </div>
                    <div class="w-px h-8 bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-xl font-bold">100%</p>
                        <p class="text-[9px] text-blue-200 font-bold uppercase tracking-tighter">Transparan</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const passwordInput = document.getElementById(inputId);
            const eyeIcon = document.getElementById(iconId);
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        document.getElementById('registerForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            const text = document.getElementById('btnText');
            const loader = document.getElementById('btnLoader');
            
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            text.innerText = 'Memproses...';
            loader.classList.remove('hidden');
        });
    </script>

</body>
</html>
