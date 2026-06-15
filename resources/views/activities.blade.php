@extends('layouts.app')
@section('title', 'Kegiatan & Capaian')
@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')

<section class="hero-section pt-48 pb-32 bg-gradient-to-br from-neutral-900 via-primary-dark to-primary-800 relative overflow-hidden"
    @if(!empty($s['activities_hero_bg']))
    style="background: linear-gradient(rgba(15,32,39,0.85), rgba(15,118,110,0.78)), url('{{ $s['activities_hero_bg'] }}') center/cover no-repeat; background-size:cover; background-position:center center; background-attachment:scroll;"
    @endif>
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-label" style="color:#5eead4">{{ $s['activities_hero_label'] ?? 'Kegiatan & Capaian' }}</div>
        <h1 class="font-serif text-5xl lg:text-6xl text-white leading-tight mt-2 max-w-3xl">{{ $s['activities_hero_title'] ?? 'Jejak Perjuangan Dua Dekade' }}</h1>
        @if(!empty($s['activities_hero_desc']))
        <p class="mt-4 text-white/80 text-lg max-w-2xl leading-relaxed">{{ $s['activities_hero_desc'] }}</p>
        @endif
        <p class="text-white/60 text-lg mt-6 max-w-2xl">Dari pelatihan sensitivitas disabilitas hingga MoU dengan lembaga peradilan — BILiC terus bergerak.</p>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

<section class="py-20 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="section-label justify-center">Kronologi</div>
            <h2 class="font-serif text-4xl text-neutral-900">Perjalanan & Capaian BILiC</h2>
        </div>

        @php $grouped = $activities->groupBy('year')->sortKeysDesc(); @endphp

        @if($grouped->isEmpty())
        <div class="text-center py-16 text-neutral-400">
            <p>Belum ada kegiatan yang ditampilkan.</p>
        </div>
        @endif

        @foreach($grouped as $tahun => $items)
        <div class="mb-12">
            <div class="flex items-center gap-4 mb-6">
                <div class="text-2xl font-serif font-bold text-primary">{{ $tahun }}</div>
                <div class="flex-1 h-px bg-neutral-200"></div>
                <span class="text-xs text-neutral-400 font-medium">{{ $items->count() }} kegiatan</span>
            </div>
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($items as $activity)
                @php
                    $detailSlug = $activity->slug ?: \Illuminate\Support\Str::slug($activity->title);
                @endphp
                <a href="{{ route('activities.show', $detailSlug) }}"
                   class="fade-up bg-white rounded-2xl overflow-hidden border border-neutral-100 shadow-sm card-hover group block">
                    @if($activity->image)
                    <div class="relative h-48 overflow-hidden bg-neutral-100">
                        <img src="{{ $activity->image_url }}"
                             alt="{{ $activity->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/95 backdrop-blur-sm rounded-lg text-xs font-semibold text-primary shadow-sm">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ $activity->year }}
                            </span>
                        </div>
                    </div>
                    @endif

                    <div class="p-6">
                        <div class="flex items-start gap-4">
                            @if(!$activity->image)
                            <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-neutral-900 mb-1 text-sm group-hover:text-primary transition-colors">{{ $activity->title }}</h3>
                                @if($activity->location)
                                <div class="flex items-center gap-1.5 mb-2">
                                    <svg class="w-3.5 h-3.5 text-neutral-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                    <span class="text-xs text-neutral-400 truncate">{{ $activity->location }}</span>
                                </div>
                                @endif
                                <p class="text-neutral-500 text-xs leading-relaxed line-clamp-2">{{ $activity->description }}</p>
                                <div class="mt-3 flex items-center gap-1 text-xs font-medium text-primary opacity-0 group-hover:opacity-100 transition-opacity">
                                    Baca selengkapnya
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection
