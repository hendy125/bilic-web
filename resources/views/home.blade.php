@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero-section relative flex items-center overflow-hidden"
         style="background: linear-gradient(135deg, #0f2027 0%, #203a43 50%, #0f766e 100%); min-height: 100svh;">

    {{-- Background foto full — img tag agar tidak terpotong di mobile --}}
    @if(!empty($s['home_hero_bg']))
    <div style="position:absolute; inset:0; width:100%; height:100%; z-index:0; overflow:hidden;">
        <img src="{{ $s['home_hero_bg'] }}"
             alt=""
             style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover; object-position:top center; display:block;">
        <div style="position:absolute; inset:0; background:linear-gradient(rgba(15,32,39,0.80), rgba(15,118,110,0.72));"></div>
    </div>
    @else
    <div class="hero-blob absolute top-20 right-10 w-96 h-96 bg-primary-light"></div>
    <div class="hero-blob absolute bottom-20 left-10 w-72 h-72 bg-accent" style="animation-delay:-5s"></div>
    @endif

    <div class="absolute inset-0 pattern-dots opacity-20" style="z-index:1; pointer-events:none;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-20" style="position:relative;z-index:2;">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div>
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 rounded-full px-4 py-1.5 mb-8">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    <span class="text-white/80 text-xs font-medium tracking-wide">
                        {{ $s['home_hero_badge'] ?? 'Berdiri sejak 23 Agustus 2003' }}
                    </span>
                </div>

                @php
                    $rawTitle  = $s['home_hero_title'] ?? 'Bergerak untuk Indonesia yang Inklusif';
                    $accent    = $s['home_hero_accent'] ?? 'Indonesia';
                    $titleHtml = str_replace($accent, '<span class="italic text-accent-light">'.$accent.'</span>', e($rawTitle));
                @endphp
                <h1 class="font-serif text-5xl lg:text-6xl text-white leading-tight mb-6">
                    {!! $titleHtml !!}
                </h1>

                <p class="text-white/70 text-lg leading-relaxed mb-10 max-w-lg">
                    {{ $s['home_hero_desc'] ?? 'BILiC adalah organisasi disabilitas yang berjuang memastikan setiap penyandang disabilitas memiliki hak, suara, dan kesempatan yang setara dalam kehidupan bermasyarakat.' }}
                </p>

                <div class="flex flex-wrap gap-4">
                    <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-primary text-white rounded-xl font-semibold hover:bg-primary-dark transition-all hover:scale-105 shadow-lg shadow-primary/40">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        {{ $s['home_hero_btn1'] ?? 'Lihat Program' }}
                    </a>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3.5 bg-white/10 backdrop-blur-sm border border-white/25 text-white rounded-xl font-semibold hover:bg-white/20 transition-all">
                        {{ $s['home_hero_btn2'] ?? 'Jadi Mitra' }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>


        </div>

        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/40 scroll-bounce">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
        </div>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

{{-- ===== STATISTIK ===== --}}
<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($stats as $stat)
            <div class="fade-up bg-white rounded-2xl p-8 text-center shadow-sm border border-neutral-100 card-hover">
                <div class="stat-number">{{ $stat['number'] }}</div>
                <div class="text-sm text-neutral-500 font-medium mt-2">{{ $stat['label'] }}</div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===== TENTANG DI BERANDA ===== --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="fade-up">
                <div class="section-label">Tentang BILiC</div>
                <h2 class="font-serif text-4xl lg:text-5xl text-neutral-900 leading-tight mb-6">
                    {!! str_replace(
                        'Independent Living',
                        '<span class="text-primary italic">Independent Living</span>',
                        e($s['home_about_title'] ?? 'Filosofi Independent Living sebagai Landasan')
                    ) !!}
                </h2>
                <p class="text-neutral-600 leading-relaxed mb-4">
                    {{ $s['home_about_p1'] ?? 'Berawal dari keresahan kelompok disabilitas dan para mahasiswa melihat minimnya aksesibilitas di kota Bandung, BILiC berdiri pada 23 Agustus 2003 sebagai gerakan inklusif yang merangkul disabilitas dan non-disabilitas.' }}
                </p>
                <p class="text-neutral-600 leading-relaxed mb-8">
                    {{ $s['home_about_p2'] ?? 'BILiC berpegang pada filosofi bahwa penyandang disabilitas adalah profesional atas kedisabilitasannya sendiri. Mereka mengetahui kebutuhannya, dan memiliki hak penuh untuk menentukan hidupnya.' }}
                </p>
                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 text-primary font-semibold group">
                    Pelajari Lebih Lanjut
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- Gambar kanan: pakai foto dari settings jika ada, fallback ke grid kartu --}}
            @if(!empty($s['home_about_image']))
            <div class="fade-up">
                <img src="{{ $s['home_about_image'] }}"
                     alt="BILiC"
                     class="w-full rounded-3xl shadow-2xl object-cover max-h-96">
            </div>
            @else
            <div class="fade-up grid grid-cols-2 gap-4">
                @foreach([
                    ['bg'=>'bg-primary-50','border'=>'border-primary-100','icon_bg'=>'bg-primary','icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Terlegalisasi Resmi','desc'=>'Kemenkumham AHU-0004488.AH.01.12 Tahun 2024','mt'=>''],
                    ['bg'=>'bg-amber-50','border'=>'border-amber-100','icon_bg'=>'bg-accent','icon'=>'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z','title'=>'Non-Pemerintahan','desc'=>'Organisasi independen berbasis komunitas','mt'=>'mt-6'],
                    ['bg'=>'bg-green-50','border'=>'border-green-100','icon_bg'=>'bg-green-600','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','title'=>'Advokasi Aktif','desc'=>'UU No. 8 Tahun 2016 tentang Penyandang Disabilitas','mt'=>'-mt-3'],
                    ['bg'=>'bg-blue-50','border'=>'border-blue-100','icon_bg'=>'bg-blue-600','icon'=>'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064','title'=>'Jaringan Luas','desc'=>'MoU dengan universitas dan lembaga peradilan','mt'=>''],
                ] as $card)
                <div class="{{ $card['bg'] }} rounded-2xl p-6 border {{ $card['border'] }} {{ $card['mt'] }}">
                    <div class="w-10 h-10 {{ $card['icon_bg'] }} rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/></svg>
                    </div>
                    <h3 class="font-semibold text-neutral-800 mb-1 text-sm">{{ $card['title'] }}</h3>
                    <p class="text-xs text-neutral-500">{{ $card['desc'] }}</p>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</section>

{{-- ===== PROGRAM DI BERANDA ===== --}}
@if($programs->isNotEmpty())
<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="section-label justify-center">{{ $s['home_programs_label'] ?? 'Program Kami' }}</div>
            <h2 class="font-serif text-4xl lg:text-5xl text-neutral-900 mb-4">{{ $s['home_programs_title'] ?? 'Lima Pilar Layanan BILiC' }}</h2>
            <p class="text-neutral-500 max-w-2xl mx-auto">{{ $s['home_programs_desc'] ?? 'Program-program kami dirancang untuk mendukung penyandang disabilitas dari penguatan diri hingga kemandirian ekonomi dan advokasi hak.' }}</p>
        </div>
        @php
        $svgPaths = [
            'heart-handshake' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
            'users'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
            'scale'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>',
            'briefcase'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
            'info'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        ];
        @endphp
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($programs as $prog)
            <div class="fade-up bg-white rounded-2xl overflow-hidden shadow-sm border border-neutral-100 card-hover flex flex-col">
                {{-- Foto program jika ada --}}
                @if($prog->image)
                <div class="aspect-video overflow-hidden">
                    <img src="{{ $prog->image_url }}"
                         alt="{{ $prog->title }}"
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                </div>
                @endif
                <div class="p-7 flex-1 flex flex-col">
                    <div class="w-12 h-12 rounded-xl flex items-center justify-center mb-5"
                         style="background:{{ $prog->color }}18;color:{{ $prog->color }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            {!! $svgPaths[$prog->icon] ?? $svgPaths['info'] !!}
                        </svg>
                    </div>
                    <h3 class="font-semibold text-neutral-900 text-lg mb-2">{{ $prog->title }}</h3>
                    <p class="text-neutral-500 text-sm leading-relaxed mb-4 flex-1">{{ Str::limit($prog->description, 110) }}</p>
                    <a href="{{ route('programs') }}#{{ $prog->slug }}"
                       class="inline-flex items-center gap-1.5 text-sm font-semibold group mt-auto"
                       style="color:{{ $prog->color }}">
                        Selengkapnya
                        <svg class="w-3.5 h-3.5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-10">
            <a href="{{ route('programs') }}" class="inline-flex items-center gap-2 px-8 py-3.5 bg-primary text-white rounded-xl font-semibold hover:bg-primary-dark transition-all hover:scale-105 shadow-lg shadow-primary/30">
                Lihat Semua Program
            </a>
        </div>
    </div>
</section>
@endif

{{-- ===== CTA BAWAH ===== --}}
<section class="py-20 bg-gradient-to-br from-primary-dark to-primary relative overflow-hidden">
    <div class="absolute inset-0 pattern-dots opacity-20"></div>
    <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="font-serif text-4xl lg:text-5xl text-white mb-6">
            {{ $s['home_cta_title'] ?? 'Bersama Wujudkan Indonesia Inklusif' }}
        </h2>
        <p class="text-white/70 text-lg mb-10 max-w-2xl mx-auto">
            {{ $s['home_cta_desc'] ?? 'Bergabunglah sebagai mitra, relawan, atau donatur. Setiap kontribusi Anda berarti bagi perjuangan penyandang disabilitas Indonesia.' }}
        </p>
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('contact') }}" class="px-8 py-4 bg-white text-primary rounded-xl font-bold hover:bg-neutral-100 transition-all hover:scale-105 shadow-xl">
                {{ $s['home_cta_btn1'] ?? 'Hubungi Kami' }}
            </a>
            <a href="{{ route('about') }}" class="px-8 py-4 border-2 border-white/30 text-white rounded-xl font-semibold hover:bg-white/10 transition-all">
                {{ $s['home_cta_btn2'] ?? 'Pelajari Lebih' }}
            </a>
        </div>
    </div>
</section>

@endsection
