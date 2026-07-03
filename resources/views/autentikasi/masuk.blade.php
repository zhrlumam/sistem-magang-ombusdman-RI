<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim | Ombudsman RI Jawa Timur</title>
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

    <div class="max-w-4xl w-full bg-white rounded-[32px] shadow-xl overflow-hidden flex flex-col md:flex-row min-h-[500px] border border-gray-100">
        
        {{-- Left Side: Form --}}
        <div class="w-full md:w-[55%] p-8 md:p-12 lg:p-14 flex flex-col justify-center relative bg-white">
            
            <div class="mb-8 text-left">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" alt="Logo" class="h-8">
                </div>
                <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight mb-1">Selamat Datang</h1>
                <p class="text-gray-400 text-xs font-medium">Masuk untuk melanjutkan aktivitas Anda.</p>
            </div>
            
            {{-- Alerts --}}
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-3 rounded-lg">
                    <p class="text-green-700 text-[11px] font-bold">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error') || $errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-3 rounded-lg flex items-center">
                    <i class="fa-solid fa-circle-exclamation text-red-500 mr-2 text-xs"></i>
                    <p class="text-red-700 text-[11px] font-bold">
                        @if($errors->any()) {{ $errors->first() }} @else {{ session('error') }} @endif
                    </p>
                </div>
            @endif

            {{-- Manual Login Form --}}
            <form id="loginForm" action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div class="space-y-1">
                    <label for="email" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-5 py-3 bg-gray-50 border @error('email') border-red-200 @else border-gray-100 @enderror rounded-xl text-sm focus:outline-none focus:border-ombu-blue transition-all"
                           placeholder="nama@email.com">
                </div>

                <div class="space-y-1">
                    <div class="flex justify-between items-center px-1">
                        <label for="password" class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Password</label>
                        <a href="{{ route('kontak') }}" class="text-[10px] font-bold text-ombu-blue hover:underline">Lupa?</a>
                    </div>
                    <div class="relative">
                        <input type="password" id="password" name="password" required
                               class="w-full px-5 pr-12 py-3 bg-gray-50 border @error('password') border-red-200 @else border-gray-100 @enderror rounded-xl text-sm focus:outline-none focus:border-ombu-blue transition-all"
                               placeholder="••••••••">
                        <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-300 hover:text-ombu-blue">
                            <i id="eye-icon" class="fa-solid fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                {{-- CAPTCHA Matematika --}}
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Verifikasi Keamanan</label>
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0 bg-gradient-to-br from-ombu-dark to-ombu-blue px-5 py-3 rounded-xl text-white font-black text-sm tracking-widest select-none border border-blue-900/30 shadow-inner min-w-[130px] text-center">
                            {{ session('captcha_question') }}
                        </div>
                        <input type="number" id="captcha_answer" name="captcha_answer" required
                               class="w-full px-5 py-3 bg-gray-50 border @error('captcha_answer') border-red-200 @else border-gray-100 @enderror rounded-xl text-sm font-bold focus:outline-none focus:border-ombu-blue transition-all"
                               placeholder="Jawaban..." autocomplete="off">
                    </div>
                    @error('captcha_answer')
                        <p class="text-red-500 text-[10px] font-bold ml-1 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" id="btnLogin" class="w-full bg-ombu-blue text-white py-3.5 rounded-xl text-sm font-bold shadow-lg shadow-blue-100 hover:bg-ombu-blue-d transition-all mt-4 flex items-center justify-center gap-2">
                    <span id="btnText">Masuk Sekarang</span>
                    <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                </button>
            </form>

            <p class="text-xs text-center text-gray-400 mt-8 font-medium">
                Belum punya akun? <a href="{{ route('register') }}" class="text-ombu-blue font-bold">Daftar Baru</a>
            </p>

            <div class="mt-10 pt-6 border-t border-gray-50">
                <a href="/" class="text-gray-300 hover:text-ombu-blue transition-colors text-[10px] font-bold uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Beranda
                </a>
            </div>
        </div>

        {{-- Right Side: Visual Sidebar --}}
        <div class="hidden md:flex w-[45%] bg-ombu-blue relative overflow-hidden p-10 flex-col justify-center text-white">
            <div class="absolute inset-0 bg-gradient-to-br from-ombu-blue to-ombu-blue-d"></div>
            
            <div class="relative z-10 text-center">
                <div class="w-16 h-16 bg-white/10 rounded-2xl flex items-center justify-center mx-auto mb-6 backdrop-blur-sm border border-white/10">
                    <i class="fa-solid fa-shield-halved text-2xl text-ombu-orange"></i>
                </div>
                <h2 class="text-xl font-bold mb-3">Akses Terlindungi</h2>
                <p class="text-blue-100 text-[11px] opacity-70 leading-relaxed px-4">
                    Seluruh data pendaftar magang dienkripsi dan dikelola secara profesional sesuai SOP Ombudsman RI.
                </p>
                
                <div class="mt-8 pt-8 border-t border-white/10 flex justify-center gap-4">
                    <div class="h-1.5 w-8 bg-white/20 rounded-full overflow-hidden">
                        <div class="h-full w-1/3 bg-ombu-orange"></div>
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

        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnLogin');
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
