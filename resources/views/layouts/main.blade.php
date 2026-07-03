<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim – Ombudsman Republik Indonesia Perwakilan Jawa Timur. Informasi resmi program magang, kuota, persyaratan, dan alur pendaftaran.">
    <title>@yield('title', 'Sistem Informasi dan Pendaftaran Magang Ombudsman Jatim – Ombudsman RI Perwakilan Jawa Timur')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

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
                        ombu: {
                            blue: '#0E5EA8',
                            'blue-d': '#0b3d6e',
                            'blue-l': '#3AADE4',
                            orange: '#F4831F',
                            'orange-d': '#D96E10',
                            red: '#8C1C13',
                            dark: '#062B4D',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="{{ asset('css/simagang.css') }}">
    @stack('styles')
</head>

<body class="bg-gray-100 text-gray-800 antialiased flex flex-col min-h-screen">

{{-- Strip tipis merah–biru atas halaman --}}
<div class="topbar-ombudsman"></div>

{{-- ============================================================
     TOP HEADER — Identitas Ombudsman RI Perwakilan Jatim
============================================================ --}}
<header class="header-instansi text-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-3 flex flex-col sm:flex-row items-center sm:justify-between gap-4 sm:gap-3">
        {{-- Logo + Nama Instansi (Hidden on Mobile) --}}
        <div class="hidden sm:flex items-center gap-4">
            {{-- Logo Resmi Ombudsman RI --}}
            <a href="/" class="block flex-shrink-0">
                <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" 
                     alt="Logo Ombudsman Republik Indonesia" 
                     class="h-9 md:h-12 w-auto brightness-0 invert shadow-sm">
            </a>

        </div>

        {{-- Kontak --}}
        <div class="flex items-center justify-center sm:justify-end flex-wrap gap-x-4 gap-y-2 text-[9px] md:text-xs text-blue-100/90 font-medium">
            <a href="tel:0315042456" class="flex items-center hover:text-white transition-colors">
                <i class="fa-solid fa-phone mr-1.5 text-[8px] md:text-[9px] opacity-70"></i>(031) 504-2456
            </a>
            <a href="mailto:jatim@ombudsman.go.id" class="flex items-center hover:text-white transition-colors">
                <i class="fa-solid fa-envelope mr-1.5 text-[8px] md:text-[9px] opacity-70"></i>jatim@ombudsman.go.id
            </a>
            <span class="flex items-center">
                <i class="fa-regular fa-clock mr-1.5 text-[8px] md:text-[9px] opacity-70"></i>08.00–16.00
            </span>
        </div>
    </div>
</header>

{{-- ============================================================
     NAVBAR
============================================================ --}}
<nav class="bg-white border-b-2 sticky top-0 z-50 shadow-sm"
     style="border-bottom-color: #F59653;" id="navbar">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center justify-between" style="height:60px;">

            {{-- Logo Navbar (untuk tampilan sticky) --}}
            <a href="/" class="flex items-center gap-3">
                <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" 
                     alt="Logo Ombudsman RI" 
                     class="h-7 w-auto md:h-8">

            </a>

            <div class="hidden md:flex items-center h-full text-[13px] ml-auto pr-8 gap-1">
                <a href="{{ route('beranda') }}" class="flex items-center h-full px-4 {{ request()->routeIs('beranda') ? 'text-ombu-blue font-bold' : 'text-gray-500 hover:text-ombu-blue font-medium transition-colors' }}">Beranda</a>
                <a href="{{ route('tentang') }}" class="flex items-center h-full px-4 {{ request()->routeIs('tentang') ? 'text-ombu-blue font-bold' : 'text-gray-500 hover:text-ombu-blue font-medium transition-colors' }}">Tentang</a>
                
                {{-- Dropdown: Program --}}
                <div class="relative group h-full">
                    <button class="flex items-center gap-1.5 h-full px-4 text-gray-500 hover:text-ombu-blue font-medium transition-colors {{ request()->routeIs('prosedur') || request()->routeIs('kuota') ? 'text-ombu-blue font-bold' : '' }}">
                        Program <i class="fa-solid fa-chevron-down text-[9px] mt-0.5 group-hover:rotate-180 transition-transform"></i>
                    </button>
                    <div class="absolute left-1/2 -translate-x-1/2 top-full w-48 bg-white shadow-2xl rounded-b-2xl border border-gray-100 py-2 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all transform translate-y-2 group-hover:translate-y-0 z-50">
                        <a href="{{ route('prosedur') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-ombu-blue transition-colors">Panduan & SOP</a>
                        <a href="{{ route('kuota') }}" class="block px-6 py-3 hover:bg-blue-50 hover:text-ombu-blue transition-colors">Cek Kuota</a>
                    </div>
                </div>

                <a href="{{ route('bantuan') }}#faq-section" class="flex items-center h-full px-4 {{ request()->routeIs('bantuan') ? 'text-ombu-blue font-bold border-b-2 border-ombu-orange -mb-[2px]' : 'text-gray-500 hover:text-ombu-blue font-medium transition-colors' }}">FAQ</a>
                <a href="{{ route('kontak') }}" class="flex items-center h-full px-4 {{ request()->routeIs('kontak') ? 'text-ombu-blue font-bold' : 'text-gray-500 hover:text-ombu-blue font-medium transition-colors' }}">Kontak</a>
            </div>

            <div class="hidden md:flex items-center gap-3">
                <a href="{{ route('login') }}" class="text-[13px] font-bold text-gray-600 hover:text-ombu-blue px-4 py-2 transition-all">
                    Login
                </a>
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 text-white text-xs font-bold px-6 py-2.5 rounded-xl transition-all btn-orange shadow-lg shadow-orange-900/10 hover:-translate-y-0.5">
                    Daftar Akun
                </a>
            </div>

            <button id="btn-mobile" class="md:hidden text-gray-500 hover:text-ombu-blue ml-auto">
                <i class="fa-solid fa-bars text-lg"></i>
            </button>
        </div>
    </div>

    {{-- Mobile Overlay --}}
    <div id="mobile-overlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-[60] hidden opacity-0 transition-opacity duration-300"></div>

    {{-- Mobile Sidebar --}}
    <div id="mobile-nav" class="fixed inset-y-0 right-0 w-[280px] bg-white z-[70] translate-x-full transition-transform duration-500 ease-[cubic-bezier(0.34,1.56,0.64,1)] shadow-2xl flex flex-col md:hidden">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" class="h-6 w-auto" alt="Logo">
            <button id="close-mobile" class="w-10 h-10 flex items-center justify-center text-gray-400 hover:text-ombu-blue hover:bg-gray-50 rounded-xl transition-all">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>
        <div class="flex-grow overflow-y-auto py-6 px-4 space-y-1">
            <a href="{{ route('beranda') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('beranda') ? 'bg-blue-50 text-ombu-blue shadow-sm' : 'text-gray-600 hover:bg-gray-50' }} transition-colors">Beranda</a>
            <a href="{{ route('tentang') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('tentang') ? 'bg-blue-50 text-ombu-blue shadow-sm' : 'text-gray-600 hover:bg-gray-50' }} transition-colors">Tentang</a>
            <div class="px-4 pt-4 pb-2 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Program & Layanan</div>
            <a href="{{ route('prosedur') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('prosedur') ? 'bg-blue-50 text-ombu-blue shadow-sm' : 'text-gray-600 hover:bg-gray-50' }} transition-colors ml-2 border-l-2 border-transparent">Panduan & SOP</a>
            <a href="{{ route('kuota') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('kuota') ? 'bg-blue-50 text-ombu-blue shadow-sm' : 'text-gray-600 hover:bg-gray-50' }} transition-colors ml-2 border-l-2 border-transparent">Cek Kuota</a>
            <a href="{{ route('bantuan') }}#faq-section" class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('bantuan') ? 'bg-blue-50 text-ombu-blue shadow-sm' : 'text-gray-600 hover:bg-gray-50' }} transition-colors">FAQ</a>
            <a href="{{ route('kontak') }}" class="flex items-center px-4 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('kontak') ? 'bg-blue-50 text-ombu-blue shadow-sm' : 'text-gray-600 hover:bg-gray-50' }} transition-colors">Kontak</a>
        </div>
        <div class="p-6 border-t border-gray-100 space-y-3">
            <a href="{{ route('login') }}" class="block w-full py-3.5 text-center text-sm font-semibold text-ombu-blue border border-ombu-blue rounded-xl hover:bg-blue-50 transition-all">Login</a>
            <a href="{{ route('register') }}" class="block w-full py-3.5 text-center text-sm font-semibold text-white btn-orange rounded-xl shadow-sm hover:shadow-md transition-all">Daftar Akun</a>
        </div>
    </div>
</nav>

{{-- ============================================================
     MAIN CONTENT
============================================================ --}}
<main class="flex-grow">
    {{-- Alerts --}}
    @if(session('success') || session('error'))
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-4">
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 p-4 rounded-xl flex items-center justify-between reveal">
                    <div class="flex items-center">
                        <i class="fa-solid fa-circle-check text-green-500 text-xl mr-3"></i>
                        <p class="text-green-700 text-sm font-bold">{{ session('success') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-green-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 p-4 rounded-xl flex items-center justify-between reveal">
                    <div class="flex items-center">
                        <i class="fa-solid fa-circle-exclamation text-red-500 text-xl mr-3"></i>
                        <p class="text-red-700 text-sm font-bold">{{ session('error') }}</p>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif
        </div>
    @endif

    @yield('content')
</main>

{{-- ============================================================
     FOOTER
============================================================ --}}
<footer class="footer-bg text-white mt-auto">
    <div style="height:3px; background: linear-gradient(90deg, #F59653 0%, #A63228 45%, #2B7CC4 100%); opacity:0.85;"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-12">
        <div class="grid md:grid-cols-12 gap-10">

            {{-- Brand Section --}}
            <div class="md:col-span-5">
                <div class="flex items-center gap-4 mb-6">
                    <div class="bg-white p-1.5 rounded-lg">
                        <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" alt="Logo" class="h-10 w-auto">
                    </div>

                </div>
                <p class="text-blue-200/70 text-xs leading-relaxed mb-6 max-w-sm">
                    Mewujudkan pelayanan publik yang berintegritas dan transparan melalui pengawasan yang efektif dan partisipasi masyarakat.
                </p>
                <div class="flex gap-4">
                    <a href="https://ombudsman.go.id" target="_blank" class="w-8 h-8 rounded-full bg-blue-900/50 flex items-center justify-center text-blue-200 hover:bg-ombu-blue hover:text-white transition-all">
                        <i class="fa-solid fa-globe text-xs"></i>
                    </a>
                    <a href="mailto:jatim@ombudsman.go.id" class="w-8 h-8 rounded-full bg-blue-900/50 flex items-center justify-center text-blue-200 hover:bg-ombu-blue hover:text-white transition-all">
                        <i class="fa-solid fa-envelope text-xs"></i>
                    </a>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="md:col-span-3">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-300/60 mb-6">Navigasi</p>
                <ul class="space-y-3 text-xs text-blue-100/80">
                    <li><a href="{{ route('beranda') }}" class="hover:text-white transition-colors">Beranda</a></li>
                    <li><a href="{{ route('tentang') }}" class="hover:text-white transition-colors">Tentang Program</a></li>
                    <li><a href="{{ route('kuota') }}" class="hover:text-white transition-colors">Cek Kuota</a></li>
                    <li><a href="{{ route('bantuan') }}#faq-section" class="hover:text-white transition-colors">Bantuan & FAQ</a></li>
                    <li><a href="{{ route('kontak') }}" class="hover:text-white transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

            {{-- Contact Section --}}
            <div class="md:col-span-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-blue-300/60 mb-6">Alamat & Kontak</p>
                <ul class="space-y-4 text-xs text-blue-100/80">
                    <li class="flex gap-3 items-start">
                        <i class="fa-solid fa-location-dot mt-0.5 text-ombu-orange"></i>
                        <span>Jl. Indragiri No.62, Sawunggaling, Wonokromo, Surabaya 60241</span>
                    </li>
                    <li class="flex gap-3 items-center">
                        <i class="fa-solid fa-phone text-blue-300"></i>
                        <span>(031) 504-2456</span>
                    </li>
                    <li class="flex gap-3 items-center">
                        <i class="fa-regular fa-clock text-blue-300"></i>
                        <span>Senin – Jumat, 08:00 – 16:00 WIB</span>
                    </li>
                </ul>
            </div>

        </div>

        <div class="border-t border-white/5 mt-12 pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-[10px] text-blue-300/40 uppercase tracking-widest font-medium">
            <p>&copy; {{ date('Y') }} Ombudsman RI Jawa Timur</p>

        </div>
    </div>
</footer>

{{-- ============================================================
     JAVASCRIPT
============================================================ --}}
<script>
    // Mobile nav logic
    const btnMobile = document.getElementById('btn-mobile');
    const closeMobile = document.getElementById('close-mobile');
    const mobileNav = document.getElementById('mobile-nav');
    const mobileOverlay = document.getElementById('mobile-overlay');

    function openNav() {
        mobileNav.classList.remove('translate-x-full');
        mobileOverlay.classList.remove('hidden');
        setTimeout(() => {
            mobileOverlay.classList.remove('opacity-0');
        }, 10);
        document.body.style.overflow = 'hidden'; // Prevent scroll
    }

    function closeNav() {
        mobileNav.classList.add('translate-x-full');
        mobileOverlay.classList.add('opacity-0');
        setTimeout(() => {
            mobileOverlay.classList.add('hidden');
        }, 300);
        document.body.style.overflow = ''; // Restore scroll
    }

    btnMobile?.addEventListener('click', openNav);
    closeMobile?.addEventListener('click', closeNav);
    mobileOverlay?.addEventListener('click', closeNav);

    // Progress bar kuota
    var pbDone = false;
    function animateBars() {
        if (pbDone) return;
        document.querySelectorAll('.pbar').forEach(function (el) {
            el.style.width = el.getAttribute('data-w');
        });
        pbDone = true;
    }
    var kuotaEl = document.getElementById('kuota');
    if (kuotaEl) {
        new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) animateBars(); });
        }, { threshold: 0.15 }).observe(kuotaEl);
    }

    // Scroll reveal (Dinamis keatas & kebawah)
    const revealOptions = { 
        threshold: 0.1,
        rootMargin: "0px 0px -50px 0px"
    };
    
    const scrollObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
            } else {
                // Menghilangkan class visible agar animasi terulang saat scroll keatas/kebawah
                entry.target.classList.remove('visible');
            }
        });
    }, revealOptions);

    document.querySelectorAll('.reveal').forEach(el => {
        scrollObserver.observe(el);
    });
</script>
@stack('scripts')
</body>
</html>
