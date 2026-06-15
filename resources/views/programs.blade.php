@extends('layouts.app')
@section('title', 'Program Layanan')
@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')

<section class="hero-section pt-48 pb-32 bg-gradient-to-br from-neutral-900 via-primary-dark to-primary-800 relative overflow-hidden"
    @if(!empty($s['programs_hero_bg']))
    style="background: linear-gradient(rgba(15,32,39,0.85), rgba(15,118,110,0.78)), url('{{ $s['programs_hero_bg'] }}') center/cover no-repeat; background-size:cover; background-position:center center; background-attachment:scroll;"
    @endif>
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-label" style="color:#5eead4">{{ $s['programs_hero_label'] ?? 'Program BILiC' }}</div>
        <h1 class="font-serif text-5xl lg:text-6xl text-white leading-tight mt-2 max-w-3xl">{{ $s['programs_hero_title'] ?? 'Lima Pilar Layanan untuk Disabilitas' }}</h1>
        @if(!empty($s['programs_hero_desc']))
        <p class="mt-4 text-white/80 text-lg max-w-2xl leading-relaxed">{{ $s['programs_hero_desc'] }}</p>
        @endif
        <p class="text-white/60 text-lg mt-6 max-w-2xl">Setiap program dirancang dengan pendekatan berbasis hak dan filosofi Independent Living.</p>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

<section class="py-12 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl p-8 border border-neutral-100 shadow-sm flex flex-col md:flex-row gap-6 items-center">
            <div class="w-16 h-16 bg-primary rounded-2xl flex items-center justify-center flex-shrink-0">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
            </div>
            <div>
                <p class="font-semibold text-neutral-900 mb-1">Filosofi Independent Living sebagai Fondasi</p>
                <p class="text-neutral-500 text-sm leading-relaxed">Semua program BILiC berlandaskan filosofi <em>Independent Living</em> — keyakinan bahwa penyandang disabilitas adalah profesional atas kondisinya sendiri, memiliki hak untuk menentukan hidupnya, dan mampu berpartisipasi penuh dalam masyarakat.</p>
            </div>
        </div>
    </div>
</section>

@php
$svgPaths = [
    'heart-handshake' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>',
    'users'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
    'scale'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"/>',
    'briefcase'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>',
    'info'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'book-open'       => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>',
    'globe'           => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>',
    'star'            => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>',
];
@endphp

@foreach($programs as $i => $prog)
<section id="{{ $prog->slug }}" class="py-20 {{ $i % 2 === 0 ? 'bg-neutral-50' : 'bg-white' }}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center {{ $i % 2 !== 0 ? 'lg:grid-flow-col-dense' : '' }}">
            <div class="fade-up {{ $i % 2 !== 0 ? 'lg:col-start-2' : '' }}">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center" style="background:{{ $prog->color }}22;color:{{ $prog->color }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths[$prog->icon] ?? $svgPaths['info'] !!}</svg>
                    </div>
                    <span class="text-xs font-bold uppercase tracking-widest" style="color:{{ $prog->color }}">Program {{ str_pad($i+1, 2, '0', STR_PAD_LEFT) }}</span>
                </div>
                <h2 class="font-serif text-4xl text-neutral-900 mb-2">{{ $prog->title }}</h2>
                @if($prog->tagline)
                <p class="italic text-lg mb-6" style="color:{{ $prog->color }}">"{{ $prog->tagline }}"</p>
                @endif
                <p class="text-neutral-600 leading-relaxed mb-8">{{ $prog->description }}</p>
                @if(!empty($prog->benefits_list))
                <div>
                    <p class="font-semibold text-neutral-800 text-sm uppercase tracking-wider mb-4">Layanan & Manfaat</p>
                    <ul class="space-y-2.5">
                        @foreach($prog->benefits_list as $m)
                        <li class="flex gap-3 items-start">
                            <div class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5" style="background:{{ $prog->color }}22">
                                <svg class="w-3 h-3" fill="none" stroke="{{ $prog->color }}" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            </div>
                            <span class="text-neutral-600 text-sm leading-relaxed">{{ $m }}</span>
                        </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
            <div class="fade-up {{ $i % 2 !== 0 ? 'lg:col-start-1 lg:row-start-1' : '' }}">
                <div class="rounded-3xl p-10 relative overflow-hidden" style="background:linear-gradient(135deg,{{ $prog->color }}18,{{ $prog->color }}05);border:1.5px solid {{ $prog->color }}22">
                    <div class="absolute inset-0 pattern-grid opacity-20"></div>
                    <div class="absolute top-0 right-0 w-48 h-48 rounded-full opacity-10" style="background:{{ $prog->color }};transform:translate(30%,-30%)"></div>
                    
                    @if($prog->image)
                        <div class="relative mb-6 rounded-2xl overflow-hidden shadow-lg">
                            <img src="{{ $prog->image_url }}" 
                                 alt="{{ $prog->title }}" 
                                 class="w-full h-64 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                        </div>
                    @else
                        <div class="w-20 h-20 rounded-2xl flex items-center justify-center mb-6" style="background:{{ $prog->color }};color:white">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">{!! $svgPaths[$prog->icon] ?? $svgPaths['info'] !!}</svg>
                        </div>
                    @endif
                    
                    <h3 class="font-serif text-2xl text-neutral-900 mb-3 relative">{{ $prog->title }}</h3>
                    <p class="text-neutral-500 text-sm mb-8 relative">{{ count($prog->benefits_list) }} layanan tersedia</p>
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-sm text-white transition-all hover:scale-105 relative" style="background:{{ $prog->color }};box-shadow:0 8px 24px {{ $prog->color }}40">
                        Hubungi untuk Info
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endforeach

@if($programs->isEmpty())
<section class="py-32 bg-neutral-50 text-center text-neutral-400">
    <p>Program sedang dalam pembaruan. Silakan kunjungi kembali.</p>
</section>
@endif

<section class="py-16 bg-neutral-900">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="font-serif text-3xl text-white mb-4">Ingin Bergabung atau Berkolaborasi?</h2>
        <p class="text-neutral-400 mb-8">BILiC selalu terbuka untuk mitra, relawan, dan individu yang ingin berkontribusi.</p>
        <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-primary text-white rounded-xl font-bold hover:bg-primary-dark transition-all hover:scale-105 shadow-lg shadow-primary/30">Hubungi Kami Sekarang</a>
    </div>
</section>
@endsection
