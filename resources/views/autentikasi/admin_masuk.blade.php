<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator | SIPMOJATIM Ombudsman RI Jatim</title>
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
                        'ombu-dark': '#062B4D',
                        'ombu-orange': '#F4831F',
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

    <div class="max-w-4xl w-full bg-white rounded-[32px] shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[550px] border border-gray-100 relative">
        
        {{-- Left Side: Admin Form --}}
        <div class="w-full md:w-[55%] p-8 md:p-12 lg:p-14 flex flex-col justify-center relative bg-white">
            
            <div class="mb-10 text-left">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" alt="Logo Ombudsman" class="h-10">
                </div>
                <h1 class="text-2xl font-black text-gray-900 tracking-tight mb-1">Otoritas Admin</h1>
                <p class="text-gray-400 text-xs font-bold uppercase tracking-widest">Akses Pengawasan Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim</p>
            </div>

            {{-- Alerts / Errors --}}
            @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 rounded-r-xl flex items-center gap-3 animate-shake">
                <i class="fa-solid fa-circle-exclamation text-red-500 text-xs"></i>
                <p class="text-[11px] font-bold text-red-700 uppercase tracking-tight">{{ $errors->first() }}</p>
            </div>
            @endif

            <form id="adminLoginForm" action="{{ route('admin.login.proses') }}" method="POST" class="space-y-5">
                @csrf
                
                {{-- Email Field --}}
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest ml-1">Email / Username Admin</label>
                    <div class="relative">
                        <i class="fa-solid fa-user-shield absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-xs"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-11 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue transition-all font-medium"
                               placeholder="admin@ombudsman.go.id">
                    </div>
                </div>

                {{-- Password Field --}}
                <div class="space-y-1.5">
                    <div class="flex justify-between items-center px-1">
                        <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Kata Sandi</label>
                        <a href="#" class="text-[9px] font-bold text-ombu-blue hover:underline uppercase tracking-widest">Lupa?</a>
                    </div>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-xs"></i>
                        <input type="password" id="password" name="password" required
                               class="w-full px-11 pr-12 py-3.5 bg-gray-50 border border-gray-100 rounded-2xl text-sm focus:outline-none focus:border-ombu-blue transition-all font-medium"
                               placeholder="••••••••">
                        <button type="button" onclick="togglePassword('password', 'eye-icon')" class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-300 hover:text-ombu-blue transition-colors">
                            <i id="eye-icon" class="fa-solid fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit" id="btnLogin" class="w-full bg-ombu-blue text-white py-4 rounded-2xl text-sm font-black shadow-xl shadow-blue-100 hover:bg-ombu-dark hover:-translate-y-1 transition-all mt-6 flex items-center justify-center gap-3 group uppercase tracking-widest">
                    <span id="btnText">Masuk ke Panel</span>
                    <i id="btnLoader" class="fa-solid fa-circle-notch fa-spin hidden"></i>
                    <i id="btnIcon" class="fa-solid fa-arrow-right-to-bracket text-xs opacity-50 group-hover:translate-x-1 transition-transform"></i>
                </button>
            </form>

            <div class="mt-12 pt-8 border-t border-gray-50">
                <a href="/" class="text-gray-300 hover:text-ombu-blue transition-colors text-[10px] font-bold uppercase tracking-widest flex items-center gap-2">
                    <i class="fa-solid fa-arrow-left"></i> Kembali ke Beranda Utama
                </a>
            </div>
        </div>

        {{-- Right Side: Admin Visual Branding --}}
        <div class="hidden md:flex w-[45%] bg-ombu-dark relative overflow-hidden p-12 flex-col justify-center text-white">
            <div class="absolute inset-0 bg-gradient-to-br from-ombu-dark to-ombu-blue opacity-90"></div>
            
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/10 rounded-3xl flex items-center justify-center mb-8 backdrop-blur-md border border-white/10 shadow-2xl">
                    <i class="fa-solid fa-shield-halved text-2xl text-ombu-orange"></i>
                </div>
                <h2 class="text-2xl font-black mb-4 leading-tight">Otoritas Tinggi<br>Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim</h2>
                <p class="text-blue-100 text-xs font-medium opacity-60 leading-relaxed">
                    Panel ini khusus digunakan oleh administrator untuk melakukan seleksi berkas, pengelolaan kuota, dan pengawasan program magang Ombudsman RI Jawa Timur.
                </p>
                
                <div class="mt-12 space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 bg-white/5 rounded-xl flex items-center justify-center text-[10px] border border-white/5">
                            <i class="fa-solid fa-fingerprint text-ombu-orange"></i>
                        </div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">Verified Access Only</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="w-8 h-8 bg-white/5 rounded-xl flex items-center justify-center text-[10px] border border-white/5">
                            <i class="fa-solid fa-user-secret text-ombu-orange"></i>
                        </div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-white/40">Encrypted Activity Log</p>
                    </div>
                </div>
            </div>

            {{-- Decorative Element --}}
            <i class="fa-solid fa-landmark absolute -right-12 -bottom-12 text-[15rem] text-white opacity-5 -rotate-12 pointer-events-none"></i>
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

        document.getElementById('adminLoginForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnLogin');
            const text = document.getElementById('btnText');
            const loader = document.getElementById('btnLoader');
            const icon = document.getElementById('btnIcon');
            
            btn.disabled = true;
            btn.classList.add('opacity-70', 'cursor-not-allowed');
            text.innerText = 'Memproses...';
            loader.classList.remove('hidden');
            icon.classList.add('hidden');
        });
    </script>

</body>
</html>
