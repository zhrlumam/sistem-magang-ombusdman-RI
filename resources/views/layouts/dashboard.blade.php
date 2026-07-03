<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard | Ombudsman Jatim')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">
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
    <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-40 hidden md:hidden transition-all duration-300 opacity-0"></div>

    <div class="flex h-screen overflow-hidden relative">
        
        {{-- Sidebar --}}
        <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200 flex flex-col flex-shrink-0 z-50 transition-transform duration-300 -translate-x-full md:translate-x-0 md:static">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div class="flex flex-col items-center gap-4 text-center w-full">
                    <img src="{{ asset('images/Logo_Ombudsman_Republik_Indonesia.svg') }}" class="h-12 w-auto">
                    <div>
                        <p class="text-[11px] font-bold text-ombu-blue uppercase tracking-widest leading-none">SIPMOJATIM</p>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest mt-2">Jawa Timur</p>
                    </div>
                </div>
                {{-- Close Button for Mobile --}}
                <button onclick="toggleSidebar()" class="md:hidden text-gray-400 hover:text-ombu-blue">
                    <i class="fa-solid fa-xmark text-xl"></i>
                </button>
            </div>

            <nav class="flex-grow py-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-6 py-3 text-xs font-bold transition-all uppercase tracking-widest {{ request()->routeIs('dashboard') ? 'sidebar-item-active text-ombu-blue' : 'text-gray-500 hover:text-ombu-blue group' }}">
                    <i class="fa-solid fa-gauge-high w-5 text-center"></i> Dashboard
                </a>
                <a href="{{ route('pendaftaran.index') }}" class="flex items-center gap-3 px-6 py-3 text-xs font-bold transition-all group uppercase tracking-widest {{ request()->routeIs('pendaftaran.index') ? 'sidebar-item-active text-ombu-blue' : 'text-gray-500 hover:text-ombu-blue' }}">
                    <i class="fa-solid fa-file-signature w-5 text-center"></i> Daftar Magang
                </a>
                <a href="{{ route('pendaftaran.status') }}" class="flex items-center gap-3 px-6 py-3 text-xs font-bold transition-all group uppercase tracking-widest {{ request()->routeIs('pendaftaran.status') ? 'sidebar-item-active text-ombu-blue' : 'text-gray-500 hover:text-ombu-blue' }}">
                    <i class="fa-solid fa-clipboard-check w-5 text-center"></i> Status Seleksi
                </a>
                <a href="{{ route('profil.saya') }}" class="flex items-center gap-3 px-6 py-3 text-xs font-bold transition-all uppercase tracking-widest {{ request()->routeIs('profil.saya') ? 'sidebar-item-active text-ombu-blue' : 'text-gray-500 hover:text-ombu-blue group' }}">
                    <i class="fa-solid fa-user w-5 text-center"></i> Profil Saya
                </a>
            </nav>

            <div class="px-6 pb-6">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
                <button type="button" onclick="confirmLogout()" class="w-full flex items-center gap-3 px-4 py-2 text-xs font-bold text-red-500 hover:bg-red-50 rounded-lg transition-colors uppercase tracking-widest">
                    <i class="fa-solid fa-sign-out-alt"></i> Keluar
                </button>
            </div>
        </aside>

        {{-- Main Page Content --}}
        <div class="flex-grow flex flex-col min-w-0 bg-gray-100 overflow-hidden">
            
            {{-- Top Navbar --}}
            <header class="h-20 bg-white border-b border-gray-100 flex items-center justify-between px-6 md:px-10 py-6 sticky top-0 z-40 shadow-sm shadow-gray-200/5">
                <div class="flex items-center gap-6">
                    {{-- Hamburger Menu --}}
                    <button onclick="toggleSidebar()" class="md:hidden w-11 h-11 flex items-center justify-center text-gray-500 hover:bg-gray-50 rounded-xl transition-all">
                        <i class="fa-solid fa-bars-staggered text-lg"></i>
                    </button>

                    {{-- Breadcrumb --}}
                    <div class="hidden md:flex items-center gap-3 py-1">
                        <div class="w-8 h-8 bg-slate-50 rounded-lg flex items-center justify-center text-slate-400">
                            <i class="fa-solid fa-home text-[11px]"></i>
                        </div>
                        <span class="text-gray-200 font-light">/</span>
                        <span class="text-[10px] font-semibold uppercase tracking-[0.15em] text-ombu-dark">@yield('title_short', 'Dashboard')</span>
                    </div>
                </div>

                <div class="flex items-center gap-4 md:gap-8">
                    <button onclick="checkNotif()" class="relative w-11 h-11 flex items-center justify-center text-gray-400 hover:text-ombu-blue hover:bg-blue-50 rounded-xl transition-all group">
                        <i class="fa-solid fa-bell text-lg transition-transform group-hover:rotate-12"></i>
                        @if(Auth::user()->notifikasi->where('sudah_dibaca', 0)->count() > 0)
                            <span id="notifBadge" class="absolute top-3 right-3 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white"></span>
                        @endif
                    </button>

                    <div class="w-px h-8 bg-gray-100 hidden sm:block"></div>

                    {{-- Profile Link --}}
                    <a href="{{ route('profil.saya') }}" class="flex items-center gap-4 group transition-all">
                        <div class="text-right hidden sm:block">
                            <p class="text-[10px] font-semibold text-gray-900 leading-none group-hover:text-ombu-blue transition-colors">{{ Auth::user()->nama }}</p>
                            <p class="text-[9px] text-gray-400 font-medium uppercase tracking-widest mt-1.5">Mahasiswa</p>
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
                    </a>
                </div>
            </header>

            @if(session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: "{{ session('success') }}",
                        icon: 'success',
                        confirmButtonText: 'Tutup',
                        confirmButtonColor: '#0E5EA8',
                        customClass: {
                            popup: 'rounded-[2rem]',
                            confirmButton: 'rounded-xl text-xs font-black uppercase tracking-widest px-8'
                        }
                    });
                });
            </script>
            @endif

            {{-- Main Content Window --}}
            <main class="flex-grow overflow-y-auto p-6 md:p-10">
                @yield('content')
            </main>

        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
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
        document.getElementById('sidebarOverlay').addEventListener('click', toggleSidebar);

        function confirmLogout() {
            Swal.fire({
                title: 'Akhiri Sesi?',
                text: "Anda akan keluar dari sistem informasi dan pendaftaran magang ombudsman jatim.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#0E5EA8',
                confirmButtonText: 'Ya, Keluar',
                cancelButtonText: 'Batal',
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

        function checkNotif() {
            const hasNotif = document.getElementById('notifBadge');
            @php
                $recentNotifs = Auth::user()->notifikasi()->where('sudah_dibaca', 0)->latest()->limit(3)->get();
            @endphp

            if (!hasNotif) {
                Swal.fire({
                    title: 'Pesan Terbaca',
                    text: 'Tidak ada pemberitahuan baru yang belum dibaca.',
                    icon: 'info',
                    confirmButtonColor: '#0E5EA8',
                    confirmButtonText: 'Tutup',
                    customClass: {
                        popup: 'rounded-[2rem]',
                        confirmButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8'
                    }
                });
            } else {
                let listHtml = '<div class="text-left space-y-4 py-4">';
                @foreach($recentNotifs as $rn)
                    listHtml += `
                        <div class="p-4 bg-gray-50 rounded-2xl border border-gray-100">
                            <p class="text-[10px] font-black text-ombu-blue uppercase tracking-widest mb-1">{{ $rn->judul }}</p>
                            <p class="text-[11px] text-gray-600 leading-relaxed">{{ Str::limit($rn->pesan, 80) }}</p>
                        </div>
                    `;
                @endforeach
                listHtml += '</div>';

                Swal.fire({
                    title: 'Pemberitahuan Baru',
                    html: listHtml,
                    icon: 'info',
                    showCancelButton: true,
                    confirmButtonText: 'Lihat Semua',
                    cancelButtonText: 'Tutup',
                    confirmButtonColor: '#0E5EA8',
                    customClass: {
                        popup: 'rounded-[2.5rem]',
                        confirmButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8',
                        cancelButton: 'rounded-xl text-[10px] font-black uppercase tracking-widest px-8'
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('dashboard') }}";
                    }
                });
            }
        }
    </script>

    <script>
        // ── Dashboard Scroll Reveal Observer ──
        const dashObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('dash-visible');
                } else {
                    entry.target.classList.remove('dash-visible');
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.dash-reveal, .dash-reveal-left').forEach(el => {
                dashObserver.observe(el);
            });
        });
    </script>

</body>
</html>
