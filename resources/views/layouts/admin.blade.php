<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel | Ombudsman RI Jatim')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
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
    
    <style>
        /* ── Dashboard Scroll Reveal ── */
        .dash-reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.6s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dash-reveal.dash-visible {
            opacity: 1;
            transform: translateY(0);
        }
        /* Delay bertahap untuk elemen bersusun */
        .dash-reveal:nth-child(1) { transition-delay: 0ms; }
        .dash-reveal:nth-child(2) { transition-delay: 80ms; }
        .dash-reveal:nth-child(3) { transition-delay: 160ms; }
        .dash-reveal:nth-child(4) { transition-delay: 240ms; }
        .dash-reveal:nth-child(5) { transition-delay: 320ms; }

        /* Slide dari kiri untuk sidebar */
        .dash-reveal-left {
            opacity: 0;
            transform: translateX(-20px);
            transition: opacity 0.5s cubic-bezier(0.16, 1, 0.3, 1),
                        transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .dash-reveal-left.dash-visible {
            opacity: 1;
            transform: translateX(0);
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased min-h-screen">

    {{-- Overlay for Mobile --}}
    <div id="adminOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden transition-all duration-300 opacity-0"></div>

    <div class="flex h-screen overflow-hidden relative">
        
        {{-- Admin Sidebar (Dark Mode for differentiation) --}}
        <aside id="adminSidebar" class="fixed inset-y-0 left-0 w-64 bg-ombu-dark flex flex-col flex-shrink-0 z-50 transition-transform duration-300 -translate-x-full md:translate-x-0 md:static shadow-2xl md:shadow-none">
            <div class="p-6 border-b border-white/10 flex items-center justify-between">
                <div class="flex flex-col items-center gap-4 text-center w-full">
                    <div class="bg-white p-2.5 rounded-2xl shadow-sm">
                        <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" class="h-10 w-auto">
                    </div>
                    <div>
                        <p class="text-[11px] font-bold text-white uppercase tracking-widest leading-none">SIPMOJATIM</p>
                        <p class="text-[10px] text-ombu-orange uppercase tracking-widest mt-2">Administrator</p>
                    </div>
                </div>
                {{-- Close Button for Mobile --}}
                <button onclick="toggleAdminSidebar()" class="md:hidden text-white/50 hover:text-white">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <nav class="flex-grow py-6 overflow-y-auto custom-scrollbar space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/dasbor') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-chart-pie w-5 text-center text-sm"></i>
                    <span>Ringkasan</span>
                </a>

                <div class="px-8 pt-5 pb-2 text-[10px] font-semibold text-white/40 uppercase tracking-widest">Operasional</div>
                <a href="{{ route('admin.seleksi') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/seleksi*') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-user-check w-5 text-center text-sm"></i>
                    <span>Seleksi Berkas</span>
                </a>
                <a href="{{ route('admin.pendaftaran') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/pendaftaran*') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-folder-open w-5 text-center text-sm"></i>
                    <span>Riwayat</span>
                </a>

                @if(Auth::user()->role === 'super_admin')
                <div class="px-8 pt-5 pb-2 text-[10px] font-semibold text-white/40 uppercase tracking-widest">Manajemen</div>
                <a href="{{ route('admin.mahasiswa') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/mahasiswa') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-users w-5 text-center text-sm"></i>
                    <span>Mahasiswa</span>
                </a>
                <a href="{{ route('admin.periode') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/periode') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-calendar-days w-5 text-center text-sm"></i>
                    <span>Batch Magang</span>
                </a>
                <a href="{{ route('admin.pengumuman') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/pengumuman') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-bullhorn w-5 text-center text-sm"></i>
                    <span>Pengumuman</span>
                </a>

                <div class="px-8 pt-5 pb-2 text-[10px] font-semibold text-white/40 uppercase tracking-widest">Sistem</div>
                <a href="{{ route('admin.notifikasi') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/notifikasi*') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-bell w-5 text-center text-sm"></i>
                    <span>Notifikasi</span>
                </a>
                <a href="{{ route('admin.laporan') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/laporan*') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-file-pdf w-5 text-center text-sm"></i>
                    <span>Laporan</span>
                </a>
                <a href="{{ route('admin.pengguna') }}" class="mx-4 flex items-center gap-3 px-4 py-3 text-xs font-bold rounded-xl transition-all uppercase tracking-widest {{ request()->is('admin/pengguna*') ? 'bg-ombu-blue text-white shadow-lg shadow-ombu-blue/30' : 'text-white/60 hover:text-white hover:bg-white/5 group' }}">
                    <i class="fa-solid fa-user-gear w-5 text-center text-sm"></i>
                    <span>Petugas Admin</span>
                </a>
                @endif
            </nav>

            <div class="px-6 pb-6">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
                <button type="button" onclick="confirmLogout()" class="w-full flex items-center gap-3 px-4 py-3 text-xs font-bold text-red-400 hover:bg-red-500/10 hover:text-red-300 rounded-xl transition-colors uppercase tracking-widest">
                    <i class="fa-solid fa-sign-out-alt w-5 text-center"></i> Keluar
                </button>
            </div>
        </aside>

        {{-- Main Page Content --}}
        <div class="flex-grow flex flex-col min-w-0 bg-gray-100 overflow-hidden">
            
            <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-6 md:px-10 py-6 sticky top-0 z-40 shadow-sm shadow-gray-200/5">
                <div class="flex items-center gap-6">
                    {{-- Hamburger --}}
                    <button onclick="toggleAdminSidebar()" class="md:hidden w-11 h-11 flex items-center justify-center text-gray-500 hover:bg-gray-50 rounded-xl transition-all">
                        <i class="fa-solid fa-bars-staggered text-lg"></i>
                    </button>
                    <div class="hidden md:flex items-center gap-3 py-1">
                        <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-shield-halved text-[11px]"></i>
                        </div>
                        <span class="text-gray-200 font-light">/</span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.15em] text-ombu-dark">@yield('title_short', 'Administrator')</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 md:gap-8">
                    <div class="flex items-center gap-4 group transition-all">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] font-semibold text-gray-900 leading-none group-hover:text-ombu-blue transition-colors">{{ Auth::user()->nama }}</p>
                            <p class="text-[9px] text-ombu-orange font-medium uppercase tracking-widest mt-1.5 opacity-80">{{ Auth::user()->role === 'super_admin' ? 'Super Admin' : 'Admin' }}</p>
                        </div>
                        @php
                            $user = Auth::user();
                            $initials = collect(explode(' ', $user->nama))->map(function($v) { return substr($v, 0, 1); })->take(2)->join('');
                        @endphp
                        @if($user->profil && $user->profil->foto)
                            <div class="w-11 h-11 rounded-full overflow-hidden border-2 border-gray-100 shadow-sm group-hover:border-ombu-blue transition-all">
                                <img src="{{ asset($user->profil->foto) }}" class="w-full h-full object-cover">
                            </div>
                        @else
                            <div class="w-11 h-11 bg-ombu-blue text-white rounded-full flex items-center justify-center font-bold text-xs uppercase shadow-sm group-hover:scale-105 transition-all">{{ strtoupper($initials) }}</div>
                        @endif
                    </div>
                </div>
            </header>

            <main class="flex-grow overflow-y-auto p-6 md:p-10">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
                setTimeout(() => {
                    overlay.classList.add('opacity-100');
                    overlay.classList.remove('opacity-0');
                }, 10);
                document.body.style.overflow = 'hidden';
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('opacity-0');
                overlay.classList.remove('opacity-100');
                setTimeout(() => {
                    overlay.classList.add('hidden');
                }, 300);
                document.body.style.overflow = '';
            }
        }

        // Close on overlay click
        document.getElementById('adminOverlay').addEventListener('click', toggleAdminSidebar);

        function confirmLogout() {
            Swal.fire({
                title: 'Konfirmasi Keluar',
                text: "Apakah Anda yakin ingin mengakhiri sesi administrator?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#0E5EA8',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batalkan',
                customClass: {
                    popup: 'rounded-[2.5rem]',
                    confirmButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8',
                    cancelButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('logout-form').submit();
                }
            })
        }
    </script>

    @stack('scripts')

</body>
</html>
