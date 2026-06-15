<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Admin BILiC</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT:'#0f766e', light:'#14b8a6', dark:'#0d5c56', 50:'#f0fdfa', 100:'#ccfbf1', 200:'#99f6e4', 700:'#0f766e', 800:'#115e59', 900:'#134e4a' },
                        accent:  { DEFAULT:'#d97706', light:'#fbbf24', dark:'#b45309' },
                    },
                    fontFamily: {
                        serif: ['"DM Serif Display"', 'serif'],
                        sans:  ['"DM Sans"', 'system-ui', 'sans-serif'],
                    },
                }
            }
        }
    </script>

    <style>
        body { font-family: 'DM Sans', system-ui, sans-serif; }
        .font-serif { font-family: 'DM Serif Display', serif; }

        /* Sidebar */
        .sidebar-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 14px; border-radius: 10px;
            font-size: 13px; font-weight: 500;
            transition: all 0.15s; color: rgba(255,255,255,0.55);
            text-decoration: none;
        }
        .sidebar-link:hover { background: rgba(255,255,255,0.08); color: #fff; }
        .sidebar-link.active { background: rgba(255,255,255,0.15); color: #fff; font-weight: 600; }
        .sidebar-link .icon-wrap {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; background: rgba(255,255,255,0.08);
            transition: all 0.15s;
        }
        .sidebar-link:hover .icon-wrap,
        .sidebar-link.active .icon-wrap { background: rgba(255,255,255,0.18); }
        .sidebar-link.active .icon-wrap { background: rgba(20,184,166,0.35); }

        /* Cards & Forms */
        .admin-card { background: #fff; border-radius: 16px; border: 1px solid #f1f5f9; box-shadow: 0 1px 3px rgba(0,0,0,0.04); }
        .btn-primary { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; background: #0f766e; color: #fff; border-radius: 10px; font-size: 13px; font-weight: 600; transition: background 0.15s; border: none; cursor: pointer; text-decoration: none; }
        .btn-primary:hover { background: #0d5c56; }
        .btn-secondary { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; background: #f1f5f9; color: #475569; border-radius: 10px; font-size: 13px; font-weight: 500; transition: background 0.15s; border: none; cursor: pointer; text-decoration: none; }
        .btn-secondary:hover { background: #e2e8f0; }
        .btn-danger { display: inline-flex; align-items: center; gap: 7px; padding: 8px 16px; background: #ef4444; color: #fff; border-radius: 10px; font-size: 13px; font-weight: 600; transition: background 0.15s; border: none; cursor: pointer; }
        .btn-danger:hover { background: #dc2626; }
        .form-label { display: block; font-size: 13px; font-weight: 500; color: #374151; margin-bottom: 5px; }
        .form-input { width: 100%; padding: 9px 13px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 13px; outline: none; transition: border 0.15s, box-shadow 0.15s; background: #fff; }
        .form-input:focus { border-color: #0f766e; box-shadow: 0 0 0 3px rgba(15,118,110,0.12); }
        .form-textarea { width: 100%; padding: 9px 13px; border: 1.5px solid #e5e7eb; border-radius: 10px; font-size: 13px; outline: none; transition: border 0.15s, box-shadow 0.15s; background: #fff; resize: vertical; }
        .form-textarea:focus { border-color: #0f766e; box-shadow: 0 0 0 3px rgba(15,118,110,0.12); }
        select.form-input { appearance: none; background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e"); background-repeat: no-repeat; background-position: right 10px center; background-size: 16px; padding-right: 36px; }
        .badge-read { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 500; background: #f0fdf4; color: #15803d; }
        .badge-unread { display: inline-flex; align-items: center; gap: 4px; padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 500; background: #fffbeb; color: #d97706; }
        .alert-success { display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; border-radius: 12px; font-size: 13px; }
        .alert-error { display: flex; align-items: center; gap: 12px; padding: 14px 16px; background: #fef2f2; border: 1px solid #fecaca; color: #991b1b; border-radius: 12px; font-size: 13px; }

        /* Section labels in sidebar */
        .nav-section-label {
            font-size: 10px; font-weight: 700; text-transform: uppercase;
            letter-spacing: 0.08em; color: rgba(255,255,255,0.25);
            padding: 16px 14px 4px;
        }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(0,0,0,0.1); border-radius: 3px; }

        /* Mobile sidebar toggle */
        @media (max-width: 768px) {
            #sidebar { transform: translateX(-100%); position: fixed; z-index: 50; height: 100%; transition: transform 0.25s; }
            #sidebar.open { transform: translateX(0); }
            #sidebar-overlay { display: none; }
            #sidebar-overlay.visible { display: block; }
        }

        /* ── Admin Mobile Responsive ─────────────────────────────── */
        /* Tabel scroll horizontal di mobile */
        .admin-card .overflow-x-auto,
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        /* Card responsif */
        .admin-card { border-radius: 12px; }

        /* Page title responsif */
        @media (max-width: 640px) {
            .page-header h1 { font-size: 1.25rem; }
            .page-header p  { font-size: 0.75rem; }
            .btn-primary, .btn-secondary, .btn-danger { font-size: 0.75rem; padding: 0.4rem 0.75rem; }
            table th, table td { padding: 0.5rem 0.6rem; font-size: 0.75rem; }
            .admin-card { padding: 1rem; }
        }

        /* Tombol aksi di tabel tidak terpotong */
        .table-action-wrap { display: flex; gap: 4px; justify-content: flex-end; flex-wrap: wrap; }
    </style>
</head>

<body class="bg-slate-50 antialiased">
<div class="flex h-screen overflow-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside class="w-60 flex-shrink-0 flex flex-col overflow-y-auto" id="sidebar"
           style="background: linear-gradient(180deg, #0f2027 0%, #0f766e 100%);">

        {{-- Logo --}}
        <div class="px-4 py-5 justify-center items-center border-b border-white/10 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                @if($siteLogo)
                    <img src="{{ $siteLogo }}"
                         alt="BILiC"
                         class="h-10 w-10 justify-center items-center object-cover rounded-xl">
                @else
                    <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                         style="background: linear-gradient(135deg, #14b8a6, #0f766e);">
                        <span class="text-white font-serif text-base font-bold">B</span>
                    </div>
                    <div>
                        <div class="text-white font-serif text-lg font-bold leading-none tracking-wide">BILiC</div>
                        <div class="text-white/35 text-[10px] uppercase tracking-widest mt-0.5 font-semibold">Admin Panel</div>
                    </div>
                @endif
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 px-3 pb-4">
            @php
                $unreadCount = \App\Models\ContactMessage::unread()->count();
            @endphp

            {{-- Dashboard --}}
            <div class="nav-section-label">Menu Utama</div>

            <a href="{{ route('admin.dashboard') }}"
               class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
                Dashboard
            </a>

            <a href="{{ route('admin.programs.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.programs.*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </span>
                Program Layanan
            </a>

            <a href="{{ route('admin.activities.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.activities.*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                Kegiatan & Capaian
            </a>

            <a href="{{ route('admin.partners.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.partners.*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                Mitra Kami
            </a>

<a href="{{ route('admin.messages.index') }}"
               class="sidebar-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </span>
                <span class="flex-1">Pesan Masuk</span>
                @if($unreadCount > 0)
                <span class="text-[10px] font-bold px-1.5 py-0.5 rounded-full"
                      style="background:#d97706;color:#fff">{{ $unreadCount }}</span>
                @endif
            </a>

            {{-- Pengaturan Konten --}}
            <div class="nav-section-label">Pengaturan Konten</div>

            <a href="{{ route('admin.settings.home') }}"
               class="sidebar-link {{ request()->routeIs('admin.settings.home*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </span>
                Edit Beranda
            </a>

            <a href="{{ route('admin.settings.about') }}"
               class="sidebar-link {{ request()->routeIs('admin.settings.about*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </span>
                Edit Halaman Tentang
            </a>

            <a href="{{ route('admin.settings.contact') }}"
               class="sidebar-link {{ request()->routeIs('admin.settings.contact*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </span>
                Info Kontak
            </a>

            <a href="{{ route('admin.settings.programs') }}"
               class="sidebar-link {{ request()->routeIs('admin.settings.programs*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                Background Program
            </a>

            <a href="{{ route('admin.settings.activities') }}"
               class="sidebar-link {{ request()->routeIs('admin.settings.activities*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </span>
                Background Kegiatan
            </a>

            <a href="{{ route('admin.settings.partners') }}"
               class="sidebar-link {{ request()->routeIs('admin.settings.partners*') ? 'active' : '' }}">
                <span class="icon-wrap">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </span>
                Background Mitra Kami
            </a>

            {{-- Lihat Website --}}
            <div class="mt-3 pt-3 border-t border-white/10">
                <a href="{{ route('home') }}" target="_blank"
                   class="sidebar-link" style="color:rgba(255,255,255,0.4)">
                    <span class="icon-wrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </span>
                    Lihat Website
                </a>
            </div>
        </nav>

        {{-- User Profile --}}
        <div class="p-3 border-t border-white/10 flex-shrink-0">
            <div class="flex items-center gap-3 px-2 py-2 rounded-xl hover:bg-white/5 transition-colors">
                <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-white text-xs font-bold"
                     style="background: linear-gradient(135deg, #d97706, #b45309);">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-white text-xs font-semibold truncate leading-none">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-white/35 text-[10px] truncate mt-0.5">{{ auth()->user()->email ?? '' }}</p>
                </div>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Keluar"
                            class="text-white/30 hover:text-white/80 transition-colors p-1 rounded-lg hover:bg-white/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden md:hidden" onclick="toggleSidebar()"></div>

    {{-- ===== MAIN CONTENT ===== --}}
    <div class="flex-1 flex flex-col overflow-hidden min-w-0">

        {{-- Topbar --}}
        <header class="bg-white border-b border-slate-100 flex-shrink-0 z-30">
            <div class="flex items-center justify-between px-5 py-3.5">
                <div class="flex items-center gap-3">
                    {{-- Mobile menu toggle --}}
                    <button class="md:hidden p-2 rounded-lg hover:bg-slate-100 text-slate-500"
                            onclick="toggleSidebar()">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <div>
                        <h1 class="font-serif text-lg text-slate-900 leading-none">@yield('page-title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-400 mt-0.5">@yield('page-subtitle', 'Selamat datang di Admin BILiC')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5">
                    @if($unreadCount > 0)
                    <a href="{{ route('admin.messages.index', ['filter' => 'unread']) }}"
                       class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold"
                       style="background:#fffbeb;color:#d97706;border:1px solid #fde68a">
                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                        {{ $unreadCount }} pesan baru
                    </a>
                    @endif
                    <span class="text-xs text-slate-400 hidden sm:block">{{ now()->locale('id')->isoFormat('D MMM Y') }}</span>
                    <a href="{{ route('home') }}" target="_blank"
                       class="hidden sm:flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-medium text-slate-500 hover:bg-slate-100 transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Website
                    </a>
                </div>
            </div>
        </header>

        {{-- Page Content --}}
        <main class="flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-5 lg:p-6">

            {{-- Flash Messages --}}
            @if(session('success'))
            <div class="alert-success mb-5">
                <svg class="w-5 h-5 flex-shrink-0 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('success') }}
            </div>
            @endif

            @if(session('error'))
            <div class="alert-error mb-5">
                <svg class="w-5 h-5 flex-shrink-0 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                {{ session('error') }}
            </div>
            @endif

            @if($errors->any())
            <div class="alert-error mb-5 flex-col items-start">
                <p class="font-semibold mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Terdapat kesalahan:
                </p>
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script>
// Auto-hide alerts after 5s
setTimeout(() => {
    document.querySelectorAll('.alert-success, .alert-error').forEach(el => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 5000);

// Mobile sidebar toggle
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('visible');
}
</script>

@stack('scripts')
</body>
</html>
