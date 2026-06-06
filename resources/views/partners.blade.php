@extends('layouts.app')
@section('title', 'Mitra Kami')

@section('content')

{{-- Hero --}}
<section class="pt-48 pb-32 bg-gradient-to-br from-neutral-900 via-primary-dark to-primary-800 relative overflow-hidden"
    @if(!empty($s['partners_hero_bg']))
    style="background: linear-gradient(rgba(15,32,39,0.85), rgba(15,118,110,0.78)), url('{{ $s['partners_hero_bg'] }}') center/cover no-repeat;"
    @endif>
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-label" style="color:#5eead4">Jaringan Kolaborasi</div>
        <h1 class="font-serif text-5xl lg:text-6xl text-white leading-tight mt-2 max-w-3xl">
            {{ $s['partners_hero_title'] ?? 'Mitra Kami' }}
        </h1>
        <p class="mt-4 text-white/80 text-lg max-w-2xl leading-relaxed">
            {{ $s['partners_hero_desc'] ?? 'BILiC berkolaborasi dengan berbagai organisasi, lembaga, dan perusahaan yang berkomitmen membangun masyarakat inklusif bersama kami.' }}
        </p>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

{{-- Partners Grid --}}
<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($partners->isEmpty())
        <div class="text-center py-20">
            <div class="w-16 h-16 bg-neutral-200 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-neutral-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="text-neutral-400 text-lg">Belum ada mitra yang terdaftar.</p>
        </div>
        @else

        <div class="text-center mb-14 fade-up">
            <div class="section-label justify-center">Bersama Membangun Inklusi</div>
            <h2 class="font-serif text-4xl text-neutral-900">
                {{ $s['partners_section_title'] ?? 'Organisasi & Lembaga Mitra' }}
            </h2>
            @if(!empty($s['partners_section_desc']))
            <p class="mt-4 text-neutral-500 max-w-2xl mx-auto leading-relaxed">{{ $s['partners_section_desc'] }}</p>
            @endif
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($partners as $partner)
            <div class="fade-up group">
                @if($partner->website_url)
                <a href="{{ $partner->website_url }}" target="_blank" rel="noopener noreferrer"
                   class="block bg-white rounded-2xl border border-neutral-100 shadow-sm hover:shadow-md hover:border-primary-200 transition-all duration-300 p-6 text-center h-full">
                @else
                <div class="bg-white rounded-2xl border border-neutral-100 shadow-sm p-6 text-center h-full">
                @endif

                    {{-- Logo --}}
                    <div class="flex items-center justify-center mb-4 h-20">
                        @if($partner->logo)
                            <img src="{{ $partner->logo }}"
                                 alt="{{ $partner->name }}"
                                 class="max-h-20 max-w-full object-contain group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-16 h-16 rounded-2xl bg-primary-50 flex items-center justify-center">
                                <span class="font-serif text-2xl font-bold text-primary">
                                    {{ strtoupper(substr($partner->name, 0, 1)) }}
                                </span>
                            </div>
                        @endif
                    </div>

                    {{-- Name --}}
                    <h3 class="font-semibold text-neutral-900 text-sm leading-snug mb-1">{{ $partner->name }}</h3>

                    {{-- Description --}}
                    @if($partner->description)
                    <p class="text-xs text-neutral-400 leading-relaxed mt-1">{{ $partner->description }}</p>
                    @endif

                    {{-- Link badge --}}
                    @if($partner->website_url)
                    <div class="mt-3 inline-flex items-center gap-1 text-[11px] font-semibold text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                        Kunjungi Website
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                    </div>
                    @endif

                @if($partner->website_url)
                </a>
                @else
                </div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</section>

{{-- CTA Section --}}
<section class="py-16 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="bg-gradient-to-br from-primary-dark to-primary rounded-3xl p-12 text-white relative overflow-hidden">
            <div class="absolute inset-0 pattern-grid opacity-10"></div>
            <div class="relative">
                <h2 class="font-serif text-3xl mb-4">
                    {{ $s['partners_cta_title'] ?? 'Bergabung Bersama Kami?' }}
                </h2>
                <p class="text-white/80 mb-8 max-w-xl mx-auto leading-relaxed">
                    {{ $s['partners_cta_desc'] ?? 'Kami terbuka untuk kolaborasi dengan berbagai pihak yang memiliki visi membangun masyarakat inklusif di Indonesia.' }}
                </p>
                <a href="{{ route('contact') }}"
                   class="inline-flex items-center gap-2 bg-white text-primary font-semibold px-8 py-3 rounded-xl hover:bg-neutral-50 transition-colors shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
