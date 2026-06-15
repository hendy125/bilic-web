<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Anti-flash dark mode init (must be first in head) -->
    <script>
        (function() {
            var saved = localStorage.getItem('bilic-theme');
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (saved === 'dark' || (!saved && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="BILiC - Bandung Independent Living Center. Organisasi disabilitas yang berjuang untuk mewujudkan Indonesia inklusif dan berkeadilan.">
    <title>@yield('title', 'BILiC') | Bandung Independent Living Center</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,400&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary:   { DEFAULT: '#0f766e', light: '#14b8a6', dark: '#0d5c56', 50: '#f0fdfa', 100: '#ccfbf1', 200: '#99f6e4', 500: '#14b8a6', 600: '#0d9488', 700: '#0f766e', 800: '#115e59', 900: '#134e4a' },
                        accent:    { DEFAULT: '#d97706', light: '#fbbf24', dark: '#b45309' },
                        neutral:   { 50: '#fafaf9', 100: '#f5f5f4', 200: '#e7e5e4', 800: '#292524', 900: '#1c1917' },
                    },
                    fontFamily: {
                        serif: ['"DM Serif Display"', 'Georgia', 'serif'],
                        sans:  ['"DM Sans"', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/bilic.css') }}">

    @stack('head')
</head>
<body class="font-sans bg-neutral-50 text-neutral-900 antialiased">

    <!-- ===== NAVBAR ===== -->
    <header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="navbar">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18 py-4">

                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    @if($siteLogo)
                        <img src="{{ $siteLogo }}"
                             alt="BILiC – Bandung Independent Living Center"
                             class="h-10 w-auto object-contain group-hover:scale-105 transition-transform rounded-xl">
                    @else
                        <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-lg shadow-primary/30 group-hover:scale-105 transition-transform">
                            <span class="text-white font-serif text-lg font-bold leading-none">B</span>
                        </div>
                        <div class="flex flex-col leading-tight">
                            <span class="font-serif text-xl text-primary-dark font-bold tracking-tight">BILiC</span>
                            <span class="text-[10px] text-neutral-500 font-sans font-medium tracking-widest uppercase">Yayasan Muara Hati</span>
                        </div>
                    @endif
                </a>

                <!-- Desktop Nav -->
                <div class="hidden md:flex items-center gap-1">
                    @php
                        $navItems = [
                            ['route' => 'home',       'label' => 'Beranda'],
                            ['route' => 'about',      'label' => 'Tentang'],
                            ['route' => 'programs',   'label' => 'Program'],
                            ['route' => 'activities', 'label' => 'Kegiatan'],
                            ['route' => 'contact',    'label' => 'Kontak'],
                        ];
                    @endphp
                    @foreach($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs($item['route'])
                                     ? 'bg-primary text-white shadow-md shadow-primary/30'
                                     : 'text-neutral-700 hover:text-primary hover:bg-primary-50' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                    <a href="{{ route('partners') }}"
                       class="ml-3 px-5 py-2 bg-accent text-white rounded-lg text-sm font-semibold shadow-md shadow-accent/30 hover:bg-accent-dark transition-all duration-200 hover:scale-105">
                        Mitra Kami
                    </a>
                </div>

                <!-- Accessibility Button -->
                <button id="a11y-btn" aria-label="Menu aksesibilitas" title="Menu Aksesibilitas">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="12" cy="5" r="1.5" fill="currentColor" stroke="none"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9h6M12 9v11M9 20l3-4 3 4"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12c-1 0-1.5-1-1-2s1.5-1 2-1h8c.5 0 1.5 0 2 1s0 2-1 2"/>
                    </svg>
                </button>

                <!-- Dark Mode Toggle -->
                <button id="dark-toggle" aria-label="Toggle dark mode" title="Mode Gelap / Terang">
                    <!-- Moon icon (shown in light mode) -->
                    <svg class="icon-moon w-5 h-5 text-neutral-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                    <!-- Sun icon (shown in dark mode) -->
                    <svg class="icon-sun w-5 h-5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                    </svg>
                </button>

                <!-- Mobile menu button -->
                <button id="menu-btn" class="md:hidden p-2 rounded-lg text-neutral-600 hover:bg-neutral-100 dark:text-neutral-300 dark:hover:bg-neutral-800">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path id="menu-icon" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            <!-- Mobile menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-neutral-200 dark:border-neutral-700 dark:bg-neutral-900">
                @foreach($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-4 py-3 text-sm font-medium transition-colors
                              {{ request()->routeIs($item['route']) ? 'text-primary bg-primary-50 dark:bg-primary/10' : 'text-neutral-600 hover:text-primary hover:bg-neutral-50 dark:text-neutral-400 dark:hover:text-primary-light dark:hover:bg-neutral-800' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <div class="px-4 pt-3">
                    <a href="{{ route('contact') }}" class="block text-center px-5 py-2.5 bg-accent text-white rounded-lg text-sm font-semibold">
                        Mitra Kami
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- ===== FOOTER ===== -->
    <footer class="bg-neutral-900 text-neutral-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10">

                <!-- Brand -->
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-3 mb-4">
                        @if($siteLogo)
                            <img src="{{ $siteLogo }}"
                                 alt="BILiC"
                                 class="h-10 w-auto object-contain rounded-xl">
                        @else
                            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center">
                                <span class="text-white font-serif text-lg font-bold">B</span>
                            </div>
                            <div>
                                <div class="font-serif text-xl text-white font-bold">BILiC</div>
                                <div class="text-xs text-neutral-500 tracking-widest uppercase">Yayasan Muara Hati</div>
                            </div>
                        @endif
                    </div>
                    <p class="text-sm text-neutral-400 leading-relaxed max-w-sm mb-6">
                        Bandung Independent Living Center — organisasi disabilitas non-pemerintahan yang berjuang mewujudkan Indonesia inklusif, sejahtera dalam kesetaraan dan berkeadilan.
                    </p>
                    <div class="flex gap-3">
                        <a href="https://instagram.com/bilic_indonesia" target="_blank"
                           class="w-9 h-9 rounded-lg bg-neutral-800 flex items-center justify-center hover:bg-primary transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <a href="https://facebook.com/BILiCIndonesia" target="_blank"
                           class="w-9 h-9 rounded-lg bg-neutral-800 flex items-center justify-center hover:bg-primary transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                        </a>
                        <a href="https://bilic-indonesia.org" target="_blank"
                           class="w-9 h-9 rounded-lg bg-neutral-800 flex items-center justify-center hover:bg-primary transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-semibold text-sm tracking-wider uppercase mb-5">Navigasi</h4>
                    <ul class="space-y-2.5">
                        @foreach([['route'=>'home','label'=>'Beranda'],['route'=>'about','label'=>'Tentang BILiC'],['route'=>'programs','label'=>'Program Kami'],['route'=>'activities','label'=>'Kegiatan'],['route'=>'partners','label'=>'Mitra Kami'],['route'=>'contact','label'=>'Hubungi Kami']] as $link)
                            <li>
                                <a href="{{ route($link['route']) }}" class="text-sm text-neutral-400 hover:text-primary-light transition-colors">
                                    {{ $link['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Contact -->
                <div>
                    <h4 class="text-white font-semibold text-sm tracking-wider uppercase mb-5">Kontak</h4>
                    <ul class="space-y-3 text-sm text-neutral-400">
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-primary-light mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <span>Jl. Bumi Asih 2C, Kel. Cipamokolan, Kec. Rancasari, Kota Bandung</span>
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-primary-light mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <a href="tel:+628112111226" class="hover:text-primary-light transition-colors">+62 811-2111-226</a>
                        </li>
                        <li class="flex gap-2.5">
                            <svg class="w-4 h-4 text-primary-light mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                            <a href="mailto:info@bilic-indonesia.org" class="hover:text-primary-light transition-colors">info@bilic-indonesia.org</a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="mt-12 pt-8 border-t border-neutral-800 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-neutral-500">
                <p>© {{ date('Y') }} BILiC – Yayasan Muara Hati. Semua hak dilindungi.</p>
                <p>NPWP: 31.821.931.8.424.000 | Kemenkumham: AHU-0004488.AH.01.12 Tahun 2024</p>
            </div>
        </div>
    </footer>

    <!-- Voice toast -->
    <div id="a11y-voice-toast" role="status" aria-live="polite">
        <span class="wave"><span></span><span></span><span></span><span></span><span></span></span>
        <span id="a11y-voice-text"></span>
    </div>

    <!-- ===== ACCESSIBILITY PANEL ===== -->
    <div id="a11y-overlay" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:999;" aria-hidden="true"></div>
    <aside id="a11y-panel" role="dialog" aria-modal="true" aria-label="Menu Aksesibilitas"
           style="position:fixed;top:0;right:0;height:100%;width:340px;max-width:95vw;
                  background:#fff;z-index:1000;transform:translateX(100%);
                  transition:transform 0.3s ease;overflow-y:auto;
                  box-shadow:-4px 0 32px rgba(0,0,0,0.15);display:flex;flex-direction:column;">

        <!-- Header -->
        <div style="display:flex;align-items:center;justify-content:space-between;
                    padding:20px 20px 16px;border-bottom:1px solid #e7e5e4;flex-shrink:0;">
            <h2 style="font-size:1.1rem;font-weight:700;color:#1c1917;margin:0;font-family:'DM Sans',sans-serif;">
                Menu Aksesibilitas
            </h2>
            <button id="a11y-close" aria-label="Tutup menu aksesibilitas"
                    style="width:34px;height:34px;border-radius:50%;border:none;
                           background:#6d28d9;color:#fff;cursor:pointer;
                           display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <!-- Body -->
        <div style="flex:1;padding:8px 0 16px;overflow-y:auto;">

            <!-- Mode Suara -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5L6 9H2v6h4l5 4V5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.07 4.93a10 10 0 010 14.14M15.54 8.46a5 5 0 010 7.07"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Aktifkan Mode Suara</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-voice" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

            <!-- Ukuran Teks -->
            <div class="a11y-row" style="flex-direction:column;align-items:flex-start;gap:12px;">
                <div class="a11y-row-left">
                    <div class="a11y-icon" style="font-weight:700;font-size:1rem;letter-spacing:-1px;">Tt</div>
                    <span class="a11y-label">Atur Ukuran Teks</span>
                </div>
                <div style="display:flex;align-items:center;gap:12px;width:100%;padding:0 4px;">
                    <button class="a11y-stepper-btn" id="a11y-font-dec" aria-label="Kurangi ukuran teks">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/>
                        </svg>
                    </button>
                    <span id="a11y-font-val" style="flex:1;text-align:center;font-weight:600;font-size:0.95rem;color:#1c1917;">100%</span>
                    <button class="a11y-stepper-btn" id="a11y-font-inc" aria-label="Tambah ukuran teks">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16M4 12h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Tinggi Baris -->
            <div class="a11y-row" style="flex-direction:column;align-items:flex-start;gap:12px;">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5h18M3 12h18M3 19h18"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8l-4 4 4 4M17 8l4 4-4 4"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Atur Tinggi Baris</span>
                </div>
                <div style="display:flex;align-items:center;gap:12px;width:100%;padding:0 4px;">
                    <button class="a11y-stepper-btn" id="a11y-lh-dec" aria-label="Kurangi tinggi baris">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M20 12H4"/>
                        </svg>
                    </button>
                    <span id="a11y-lh-val" style="flex:1;text-align:center;font-weight:600;font-size:0.95rem;color:#1c1917;">1x</span>
                    <button class="a11y-stepper-btn" id="a11y-lh-inc" aria-label="Tambah tinggi baris">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16M4 12h16"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Spasi Teks -->
            <div class="a11y-row" style="flex-direction:column;align-items:flex-start;gap:12px;">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6v12"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Spasi Teks</span>
                </div>
                <div style="display:flex;gap:8px;width:100%;padding:0 4px;">
                    <button class="a11y-option-btn" data-group="spacing" data-val="normal">Kecil</button>
                    <button class="a11y-option-btn a11y-option-active" data-group="spacing" data-val="wide">Sedang</button>
                    <button class="a11y-option-btn" data-group="spacing" data-val="wider">Besar</button>
                </div>
            </div>

            <!-- Rata Tulisan -->
            <div class="a11y-row" style="flex-direction:column;align-items:flex-start;gap:12px;">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h12M4 18h8"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Rata Tulisan</span>
                </div>
                <div style="display:flex;gap:8px;width:100%;padding:0 4px;">
                    <button class="a11y-option-btn a11y-option-active" data-group="align" data-val="left" aria-label="Rata kiri" style="flex:1;padding:8px 0;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin:auto;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 11h12M3 16h18M3 21h12"/>
                        </svg>
                    </button>
                    <button class="a11y-option-btn" data-group="align" data-val="center" aria-label="Rata tengah" style="flex:1;padding:8px 0;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin:auto;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M6 11h12M3 16h18M6 21h12"/>
                        </svg>
                    </button>
                    <button class="a11y-option-btn" data-group="align" data-val="right" aria-label="Rata kanan" style="flex:1;padding:8px 0;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin:auto;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M9 11h12M3 16h18M9 21h12"/>
                        </svg>
                    </button>
                    <button class="a11y-option-btn" data-group="align" data-val="justify" aria-label="Rata kanan kiri" style="flex:1;padding:8px 0;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="margin:auto;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6h18M3 11h18M3 16h18M3 21h18"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Pertebal Huruf -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon" style="font-weight:900;font-size:1.1rem;">B</div>
                    <span class="a11y-label">Pertebal Huruf</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-bold" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

            <!-- Sorot Tautan -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Sorot Tautan</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-links" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

            <!-- Mode Monokrom -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707"/>
                            <circle cx="12" cy="12" r="4" stroke-width="2"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Mode Monokrom</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-mono" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

            <!-- Mode Kontras Terang -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18M12 12l7.07-7.07"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Mode Kontras Terang</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-contrast" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

            <!-- Perbesar Kursor -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Perbesar Kursor</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-cursor" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

            <!-- Animasi Dijeda -->
            <div class="a11y-row">
                <div class="a11y-row-left">
                    <div class="a11y-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="6" y="4" width="4" height="16" rx="1" stroke-width="2"/>
                            <rect x="14" y="4" width="4" height="16" rx="1" stroke-width="2"/>
                        </svg>
                    </div>
                    <span class="a11y-label">Animasi Dijeda</span>
                </div>
                <label class="a11y-toggle-wrap">
                    <input type="checkbox" id="a11y-anim" class="a11y-chk">
                    <span class="a11y-toggle-track"><span class="a11y-toggle-thumb"></span></span>
                </label>
            </div>

        </div>

        <!-- Footer -->
        <div style="padding:16px 20px;border-top:1px solid #e7e5e4;flex-shrink:0;">
            <button id="a11y-reset"
                    style="width:100%;padding:14px;border:none;border-radius:10px;
                           background:#6d28d9;color:#fff;font-weight:700;font-size:0.95rem;
                           cursor:pointer;font-family:'DM Sans',sans-serif;transition:background 0.2s;">
                Atur Ulang Pengaturan
            </button>
        </div>
    </aside>

    <!-- Accessibility CSS -->
    <style>
        /* Panel dark mode */
        html.dark #a11y-panel {
            background: #1c1a18;
            box-shadow: -4px 0 32px rgba(0,0,0,0.5);
        }
        html.dark #a11y-panel h2 { color: #f5f5f4; }
        html.dark #a11y-panel [style*="border-bottom"],
        html.dark #a11y-panel [style*="border-top"] {
            border-color: #292524 !important;
        }

        /* Row layout */
        .a11y-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 20px;
            border-bottom: 1px solid #f5f5f4;
        }
        html.dark .a11y-row { border-color: #292524; }
        .a11y-row-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .a11y-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: #f0fdfa;
            color: #0f766e;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-family: 'DM Sans', sans-serif;
        }
        html.dark .a11y-icon { background: rgba(15,118,110,0.2); color: #14b8a6; }
        .a11y-label {
            font-size: 0.88rem;
            font-weight: 500;
            color: #44403c;
            font-family: 'DM Sans', sans-serif;
        }
        html.dark .a11y-label { color: #d6d3d1; }

        /* Toggle switch */
        .a11y-toggle-wrap { position: relative; flex-shrink: 0; }
        .a11y-chk { position: absolute; opacity: 0; width: 0; height: 0; }
        .a11y-toggle-track {
            display: block;
            width: 44px;
            height: 24px;
            background: #d6d3d1;
            border-radius: 12px;
            cursor: pointer;
            transition: background 0.2s;
            position: relative;
        }
        .a11y-chk:checked + .a11y-toggle-track { background: #6d28d9; }
        .a11y-toggle-thumb {
            position: absolute;
            top: 3px;
            left: 3px;
            width: 18px;
            height: 18px;
            background: #fff;
            border-radius: 50%;
            transition: transform 0.2s;
            box-shadow: 0 1px 4px rgba(0,0,0,0.2);
        }
        .a11y-chk:checked + .a11y-toggle-track .a11y-toggle-thumb { transform: translateX(20px); }

        /* Stepper button */
        .a11y-stepper-btn {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: none;
            background: #6d28d9;
            color: #fff;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            transition: background 0.15s;
        }
        .a11y-stepper-btn:hover { background: #5b21b6; }
        .a11y-stepper-btn:disabled { background: #d6d3d1; cursor: not-allowed; }

        /* Option buttons (Spasi, Rata) */
        .a11y-option-btn {
            flex: 1;
            padding: 8px 4px;
            border: 1.5px solid #e7e5e4;
            border-radius: 8px;
            background: #fff;
            color: #44403c;
            font-size: 0.8rem;
            font-weight: 500;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            transition: all 0.15s;
            text-align: center;
        }
        html.dark .a11y-option-btn { background: #292524; border-color: #3d3a37; color: #d6d3d1; }
        .a11y-option-btn:hover { border-color: #6d28d9; color: #6d28d9; }
        .a11y-option-active {
            border-color: #6d28d9 !important;
            background: #ede9fe !important;
            color: #6d28d9 !important;
        }
        html.dark .a11y-option-active { background: rgba(109,40,217,0.25) !important; }

        /* Value labels in dark mode */
        html.dark #a11y-font-val,
        html.dark #a11y-lh-val { color: #f5f5f4 !important; }

        /* Reset button hover */
        #a11y-reset:hover { background: #5b21b6 !important; }

        /* ── Applied accessibility effects ── */

        /* Ukuran teks */
        body.a11y-text-sm  { font-size: 14px; }
        body.a11y-text-md  { font-size: 16px; }
        body.a11y-text-lg  { font-size: 18px; }
        body.a11y-text-xl  { font-size: 20px; }
        body.a11y-text-2xl { font-size: 22px; }
        body.a11y-text-sm  *, body.a11y-text-md  *,
        body.a11y-text-lg  *, body.a11y-text-xl  *,
        body.a11y-text-2xl * { font-size: inherit; }

        /* Tinggi baris */
        body.a11y-lh-1   * { line-height: 1.4 !important; }
        body.a11y-lh-1x5 * { line-height: 1.8 !important; }
        body.a11y-lh-2   * { line-height: 2.2 !important; }

        /* Spasi teks */
        body.a11y-spacing-normal * { letter-spacing: 0 !important; word-spacing: 0 !important; }
        body.a11y-spacing-wide   * { letter-spacing: 0.06em !important; word-spacing: 0.1em !important; }
        body.a11y-spacing-wider  * { letter-spacing: 0.12em !important; word-spacing: 0.2em !important; }

        /* Rata tulisan */
        body.a11y-align-left    p, body.a11y-align-left    li { text-align: left !important; }
        body.a11y-align-center  p, body.a11y-align-center  li { text-align: center !important; }
        body.a11y-align-right   p, body.a11y-align-right   li { text-align: right !important; }
        body.a11y-align-justify p, body.a11y-align-justify li { text-align: justify !important; }

        /* Pertebal huruf */
        body.a11y-bold * { font-weight: 700 !important; }

        /* Sorot tautan */
        body.a11y-links a {
            background: #fef08a !important;
            color: #1c1917 !important;
            text-decoration: underline !important;
            padding: 0 2px !important;
            border-radius: 2px !important;
        }
        html.dark body.a11y-links a {
            background: #facc15 !important;
            color: #111110 !important;
        }

        /* Monokrom */
        body.a11y-mono { filter: grayscale(100%); }

        /* Kontras tinggi */
        body.a11y-contrast {
            filter: contrast(1.6) brightness(1.05);
        }

        /* Perbesar kursor */
        body.a11y-cursor, body.a11y-cursor * {
            cursor: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'%3E%3Cpath d='M8 4l24 16-10 2-6 12z' fill='%23000' stroke='%23fff' stroke-width='2'/%3E%3C/svg%3E") 8 4, auto !important;
        }

        /* Animasi dijeda */
        body.a11y-anim *, body.a11y-anim *::before, body.a11y-anim *::after {
            animation-play-state: paused !important;
            transition: none !important;
        }

        /* Mode Suara — sentuh / hover elemen untuk dibacakan */
        body.a11y-voice-on [data-voice]:hover,
        body.a11y-voice-on [data-voice]:focus {
            outline: 2px solid #6d28d9 !important;
            outline-offset: 3px !important;
            border-radius: 4px;
            cursor: pointer !important;
        }
        /* Toast indikator teks sedang dibaca */
        #a11y-voice-toast {
            position: fixed;
            bottom: 24px;
            left: 50%;
            transform: translateX(-50%) translateY(80px);
            background: #1c1917;
            color: #f5f5f4;
            padding: 10px 18px;
            border-radius: 24px;
            font-size: 0.82rem;
            font-family: 'DM Sans', sans-serif;
            z-index: 9999;
            max-width: 80vw;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: transform 0.3s ease, opacity 0.3s ease;
            opacity: 0;
            pointer-events: none;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        #a11y-voice-toast.show {
            transform: translateX(-50%) translateY(0);
            opacity: 1;
        }
        #a11y-voice-toast .wave {
            display: flex;
            gap: 2px;
            align-items: center;
            flex-shrink: 0;
        }
        #a11y-voice-toast .wave span {
            display: block;
            width: 3px;
            border-radius: 2px;
            background: #14b8a6;
            animation: voiceWave 0.6s ease-in-out infinite alternate;
        }
        #a11y-voice-toast .wave span:nth-child(1) { height: 6px;  animation-delay: 0s; }
        #a11y-voice-toast .wave span:nth-child(2) { height: 12px; animation-delay: 0.1s; }
        #a11y-voice-toast .wave span:nth-child(3) { height: 8px;  animation-delay: 0.2s; }
        #a11y-voice-toast .wave span:nth-child(4) { height: 14px; animation-delay: 0.15s; }
        #a11y-voice-toast .wave span:nth-child(5) { height: 6px;  animation-delay: 0.05s; }
        @keyframes voiceWave { from { transform: scaleY(0.4); } to { transform: scaleY(1); } }

        /* Navbar a11y button */
        #a11y-btn {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: none;
            background: transparent;
            color: #78716c;
            transition: background 0.2s, color 0.2s;
            flex-shrink: 0;
        }
        #a11y-btn:hover { background: rgba(109,40,217,0.1); color: #6d28d9; }
        html.dark #a11y-btn { color: #d6d3d1; }
        html.dark #a11y-btn:hover { background: rgba(109,40,217,0.2); color: #a78bfa; }

        /* Panel open state */
        #a11y-panel.a11y-open { transform: translateX(0) !important; }

        /* ── Hero Background — Full Cover Fix ───────────────────── */
        .hero-section {
            background-size: cover !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
            background-attachment: scroll !important;
        }
        @media (max-width: 768px) {
            /* Halaman selain beranda — tinggi minimal agar foto kelihatan full */
            .hero-section:not(.min-h-screen) {
                min-height: 280px !important;
                padding-top: 5rem !important;
                padding-bottom: 3rem !important;
            }
            /* Beranda tetap full layar */
            .hero-section.min-h-screen {
                min-height: 100svh !important;
            }
            /* Semua hero: pastikan foto full cover */
            .hero-section,
            .hero-section[style] {
                background-size: cover !important;
                background-position: center center !important;
                background-attachment: scroll !important;
            }
            .hero-section h1 { font-size: 1.75rem !important; line-height: 1.25 !important; }
            .hero-section p  { font-size: 0.9rem !important; }
        }
    </style>

    <!-- JS -->
    <script>
        var navbar = document.getElementById('navbar');

        // ── Navbar — selalu solid, shadow muncul saat scroll ──
        function updateNavbar() {
            var scrolled = window.scrollY > 10;
            var dark     = document.documentElement.classList.contains('dark');

            // Background selalu solid
            navbar.style.background = dark ? '#0a0a09' : '#ffffff';

            // Shadow hanya saat scroll
            navbar.style.boxShadow = scrolled
                ? (dark ? '0 2px 16px rgba(0,0,0,0.6)' : '0 2px 12px rgba(0,0,0,0.10)')
                : (dark ? '0 1px 0 rgba(255,255,255,0.06)' : '0 1px 0 rgba(0,0,0,0.08)');

            navbar.style.backdropFilter = '';
        }
        window.addEventListener('scroll', updateNavbar);
        updateNavbar();

        // ── Mobile menu ────────────────────────────────────
        var menuBtn    = document.getElementById('menu-btn');
        var mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn) {
            menuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
                updateNavbar();
            });
        }

        // ── Dark mode toggle ───────────────────────────────
        function applyTheme(theme) {
            document.documentElement.classList.toggle('dark', theme === 'dark');
            localStorage.setItem('bilic-theme', theme);
            updateNavbar();
        }
        var darkToggle = document.getElementById('dark-toggle');
        if (darkToggle) {
            darkToggle.addEventListener('click', function () {
                var isDark = document.documentElement.classList.contains('dark');
                applyTheme(isDark ? 'light' : 'dark');
            });
        }

        // ── Fade-up animations ─────────────────────────────
        var fadeObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) entry.target.classList.add('animate-in');
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('.fade-up').forEach(function (el) { fadeObserver.observe(el); });

        // ══════════════════════════════════════════════════
        //  ACCESSIBILITY PANEL
        // ══════════════════════════════════════════════════
        var A11Y_KEY = 'bilic-a11y';
        var body     = document.body;
        var panel    = document.getElementById('a11y-panel');
        var overlay  = document.getElementById('a11y-overlay');

        // Default state
        var state = {
            voice:    false,
            fontSize: 100,
            lineH:    1,
            spacing:  'wide',
            align:    'left',
            bold:     false,
            links:    false,
            mono:     false,
            contrast: false,
            cursor:   false,
            anim:     false
        };

        // Load saved state
        try {
            var saved = JSON.parse(localStorage.getItem(A11Y_KEY));
            if (saved) state = Object.assign(state, saved);
        } catch(e) {}

        function saveState() {
            try { localStorage.setItem(A11Y_KEY, JSON.stringify(state)); } catch(e) {}
        }

        // ── Apply all settings to DOM ──────────────────────
        function applyAll() {
            // Font size
            var fsClasses = ['a11y-text-sm','a11y-text-md','a11y-text-lg','a11y-text-xl','a11y-text-2xl'];
            fsClasses.forEach(function(c){ body.classList.remove(c); });
            var fsMap = {80:'a11y-text-sm',90:'a11y-text-sm',100:'',110:'a11y-text-lg',120:'a11y-text-xl',130:'a11y-text-xl',140:'a11y-text-2xl',150:'a11y-text-2xl'};
            if (fsMap[state.fontSize]) body.classList.add(fsMap[state.fontSize]);

            // Line height
            body.classList.remove('a11y-lh-1','a11y-lh-1x5','a11y-lh-2');
            if (state.lineH <= 1)        body.classList.add('a11y-lh-1');
            else if (state.lineH <= 1.5) body.classList.add('a11y-lh-1x5');
            else                         body.classList.add('a11y-lh-2');

            // Spacing
            body.classList.remove('a11y-spacing-normal','a11y-spacing-wide','a11y-spacing-wider');
            body.classList.add('a11y-spacing-' + state.spacing);

            // Align
            body.classList.remove('a11y-align-left','a11y-align-center','a11y-align-right','a11y-align-justify');
            body.classList.add('a11y-align-' + state.align);

            // Toggles
            body.classList.toggle('a11y-bold',     state.bold);
            body.classList.toggle('a11y-links',    state.links);
            body.classList.toggle('a11y-mono',     state.mono);
            body.classList.toggle('a11y-contrast', state.contrast);
            body.classList.toggle('a11y-cursor',   state.cursor);
            body.classList.toggle('a11y-anim',     state.anim);

            // Voice mode class
            body.classList.toggle('a11y-voice-on', state.voice);
            if (!state.voice) voiceStop();

            // Update UI values
            var fv = document.getElementById('a11y-font-val');
            var lv = document.getElementById('a11y-lh-val');
            if (fv) fv.textContent = state.fontSize + '%';
            if (lv) lv.textContent = state.lineH + 'x';

            // Sync checkboxes
            var checkMap = {
                'a11y-voice':    'voice',
                'a11y-bold':     'bold',
                'a11y-links':    'links',
                'a11y-mono':     'mono',
                'a11y-contrast': 'contrast',
                'a11y-cursor':   'cursor',
                'a11y-anim':     'anim'
            };
            Object.keys(checkMap).forEach(function(id) {
                var el = document.getElementById(id);
                if (el) el.checked = !!state[checkMap[id]];
            });

            // Sync option buttons
            document.querySelectorAll('[data-group]').forEach(function(btn) {
                var group = btn.dataset.group;
                var val   = btn.dataset.val;
                var active = (group === 'spacing') ? (state.spacing === val)
                           : (group === 'align')   ? (state.align   === val) : false;
                btn.classList.toggle('a11y-option-active', active);
            });
        }

        // ── Open / close panel ─────────────────────────────
        function openPanel() {
            panel.classList.add('a11y-open');
            overlay.style.display = 'block';
            panel.removeAttribute('aria-hidden');
            document.getElementById('a11y-close').focus();
        }
        function closePanel() {
            panel.classList.remove('a11y-open');
            overlay.style.display = 'none';
            panel.setAttribute('aria-hidden', 'true');
            document.getElementById('a11y-btn').focus();
        }

        document.getElementById('a11y-btn').addEventListener('click', openPanel);
        document.getElementById('a11y-close').addEventListener('click', closePanel);
        overlay.addEventListener('click', closePanel);
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && panel.classList.contains('a11y-open')) closePanel();
        });

        // ── Checkbox toggles ──────────────────────────────
        var toggleMap = {
            'a11y-voice':    'voice',
            'a11y-bold':     'bold',
            'a11y-links':    'links',
            'a11y-mono':     'mono',
            'a11y-contrast': 'contrast',
            'a11y-cursor':   'cursor',
            'a11y-anim':     'anim'
        };
        Object.keys(toggleMap).forEach(function(id) {
            var el = document.getElementById(id);
            if (!el) return;
            el.addEventListener('change', function() {
                state[toggleMap[id]] = el.checked;
                applyAll();
                saveState();
            });
        });

        // ── Steppers ──────────────────────────────────────
        document.getElementById('a11y-font-dec').addEventListener('click', function() {
            if (state.fontSize > 80) { state.fontSize -= 10; applyAll(); saveState(); }
        });
        document.getElementById('a11y-font-inc').addEventListener('click', function() {
            if (state.fontSize < 150) { state.fontSize += 10; applyAll(); saveState(); }
        });
        document.getElementById('a11y-lh-dec').addEventListener('click', function() {
            if (state.lineH > 1) { state.lineH = Math.round((state.lineH - 0.5) * 10) / 10; applyAll(); saveState(); }
        });
        document.getElementById('a11y-lh-inc').addEventListener('click', function() {
            if (state.lineH < 3) { state.lineH = Math.round((state.lineH + 0.5) * 10) / 10; applyAll(); saveState(); }
        });

        // ── Option buttons ────────────────────────────────
        document.querySelectorAll('[data-group]').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var group = btn.dataset.group;
                var val   = btn.dataset.val;
                if (group === 'spacing') state.spacing = val;
                if (group === 'align')   state.align   = val;
                applyAll();
                saveState();
            });
        });

        // ── Reset ──────────────────────────────────────────
        document.getElementById('a11y-reset').addEventListener('click', function() {
            state = { voice:false, fontSize:100, lineH:1, spacing:'wide', align:'left',
                      bold:false, links:false, mono:false, contrast:false, cursor:false, anim:false };
            voiceStop();
            applyAll();
            saveState();
        });

        // ══════════════════════════════════════════════════
        //  MODE SUARA — Touch / Hover to Read
        // ══════════════════════════════════════════════════
        var voiceToast    = document.getElementById('a11y-voice-toast');
        var voiceTextEl   = document.getElementById('a11y-voice-text');
        var voiceTimer    = null;
        var voiceTagging  = false;

        // --- Speech helper ---
        function voiceSpeak(text) {
            if (!window.speechSynthesis || !text || !text.trim()) return;
            text = text.trim().replace(/\s+/g, ' ');
            if (text.length > 200) text = text.substring(0, 200) + '…';

            window.speechSynthesis.cancel();

            var utt = new SpeechSynthesisUtterance(text);
            utt.lang = 'id-ID';
            utt.rate = 0.95;
            utt.pitch = 1;

            // Fallback: pick Indonesian voice if available, else first local voice
            var voices = window.speechSynthesis.getVoices();
            var idVoice = voices.find(function(v) {
                return v.lang && (v.lang.startsWith('id') || v.lang.startsWith('in'));
            });
            if (idVoice) utt.voice = idVoice;

            // Show toast
            voiceTextEl.textContent = text;
            voiceToast.classList.add('show');

            utt.onend = function() {
                clearTimeout(voiceTimer);
                voiceTimer = setTimeout(function() {
                    voiceToast.classList.remove('show');
                }, 600);
            };
            utt.onerror = function() {
                voiceToast.classList.remove('show');
            };

            window.speechSynthesis.speak(utt);
        }

        function voiceStop() {
            if (window.speechSynthesis) window.speechSynthesis.cancel();
            voiceToast.classList.remove('show');
            clearTimeout(voiceTimer);
        }

        // --- Tag all readable elements with data-voice ---
        function voiceTagElements() {
            if (voiceTagging) return;
            voiceTagging = true;

            // Selector: all meaningful text containers
            var sel = [
                'h1','h2','h3','h4','h5','h6',
                'p','li','blockquote','figcaption',
                'a','button','label',
                '[data-voice-text]'
            ].join(',');

            document.querySelectorAll(sel).forEach(function(el) {
                // Skip elements already inside the a11y panel or navbar
                if (el.closest('#a11y-panel') || el.closest('#navbar')) return;
                // Skip if already tagged
                if (el.hasAttribute('data-voice')) return;
                // Skip empty
                var txt = el.innerText || el.textContent || '';
                if (!txt.trim()) return;

                el.setAttribute('data-voice', '');
                el.setAttribute('tabindex', el.tabIndex < 0 ? '0' : el.tabIndex);
            });
        }

        // --- Event handlers ---
        // Touch: touchstart for mobile (fires on finger touch)
        document.addEventListener('touchstart', function(e) {
            if (!state.voice) return;
            var target = e.target.closest('[data-voice]');
            if (!target) return;
            var txt = target.getAttribute('data-voice-text') || target.innerText || target.textContent || '';
            voiceSpeak(txt);
        }, { passive: true });

        // Pointer: click/tap for both mouse and touch
        document.addEventListener('pointerdown', function(e) {
            if (!state.voice) return;
            var target = e.target.closest('[data-voice]');
            if (!target) return;
            var txt = target.getAttribute('data-voice-text') || target.innerText || target.textContent || '';
            voiceSpeak(txt);
        });

        // Keyboard: focus for accessibility via keyboard nav
        document.addEventListener('focusin', function(e) {
            if (!state.voice) return;
            var target = e.target.closest('[data-voice]');
            if (!target) return;
            var txt = target.getAttribute('data-voice-text') || target.innerText || target.textContent || '';
            voiceSpeak(txt);
        });

        // Re-tag whenever voice is toggled on (DOM might have changed)
        document.getElementById('a11y-voice').addEventListener('change', function() {
            if (this.checked) {
                voiceTagElements();
                voiceSpeak('Mode suara aktif. Sentuh atau ketuk teks untuk mendengarkan.');
            } else {
                voiceStop();
            }
        });

        // Tag on DOMContentLoaded and also after any dynamic content
        document.addEventListener('DOMContentLoaded', function() {
            voiceTagElements();
            // Re-tag after page animations settle
            setTimeout(voiceTagElements, 1500);
        });

        // ── Init on load ───────────────────────────────────
        applyAll();
        // Tag elements immediately if voice was saved as on
        if (state.voice) voiceTagElements();
    </script>

    @stack('scripts')

    {{-- ── Floating Social Buttons (WA & IG) ───────────────────────────── --}}
    <style>
        /* Setiap tombol berdiri sendiri — tidak saling mempengaruhi */
        .fs-btn {
            position: fixed;
            right: 0;
            z-index: 999;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            height: 48px;
            width: 48px;
            border-radius: 12px 0 0 12px;
            box-shadow: -3px 3px 16px rgba(0,0,0,0.20);
            overflow: hidden;
            transition: width 0.28s cubic-bezier(.4,0,.2,1);
            text-decoration: none;
        }
        .fs-btn:hover {
            width: 152px;
        }
        .fs-btn .fs-label {
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            color: #fff;
            padding-right: 8px;
            padding-left: 10px;
            opacity: 0;
            transition: opacity 0.18s 0.06s;
            letter-spacing: 0.01em;
            flex: 1;
            text-align: right;
        }
        .fs-btn:hover .fs-label { opacity: 1; }
        .fs-btn .fs-icon {
            flex-shrink: 0;
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .fs-wa { background: #25D366; bottom: 156px; }
        .fs-ig { background: linear-gradient(135deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%); bottom: 100px; }
    </style>

    @php
        $waNumber  = '628112111226';
        $waMessage = urlencode('Mohon kirim saya informasi lebih lanjut terkait BLiC');
        $waUrl     = "https://wa.me/{$waNumber}?text={$waMessage}";
    @endphp

    {{-- WhatsApp --}}
    <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
       class="fs-btn fs-wa" title="Chat WhatsApp BILiC" aria-label="Hubungi via WhatsApp">
        <span class="fs-label">WhatsApp</span>
        <span class="fs-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="currentColor" style="color:#fff">
                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
            </svg>
        </span>
    </a>

    {{-- Instagram --}}
    <a href="https://instagram.com/bilic_indonesia" target="_blank" rel="noopener noreferrer"
       class="fs-btn fs-ig" title="Instagram BILiC" aria-label="Kunjungi Instagram BILiC">
        <span class="fs-label">Instagram</span>
        <span class="fs-icon">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" style="color:#fff">
                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/>
            </svg>
        </span>
    </a>
    {{-- ── End Floating Social Buttons ─────────────────────────────────── --}}

</body>
</html>
