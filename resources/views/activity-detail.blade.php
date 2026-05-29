@extends('layouts.app')
@section('title', $activity->title . ' — BILiC')

@section('content')

{{-- ── Hero ── --}}
<section class="pt-32 pb-12 bg-gradient-to-br from-neutral-900 via-primary-dark to-primary-800 relative overflow-hidden"
    @if(!empty($s['activities_hero_bg']))
    style="background: linear-gradient(rgba(15,32,39,0.88), rgba(15,118,110,0.80)), url('{{ $s['activities_hero_bg'] }}') center/cover no-repeat;"
    @endif>
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-white/50 mb-6">
            <a href="{{ route('home') }}" class="hover:text-white transition-colors">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('activities') }}" class="hover:text-white transition-colors">Kegiatan</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-white/80 truncate max-w-xs">{{ $activity->title }}</span>
        </nav>

        {{-- Meta --}}
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-primary/40 border border-primary/50 rounded-full text-xs font-semibold text-white">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ $activity->year }}
            </span>
            @if($activity->location)
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white/10 rounded-full text-xs text-white/70">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                {{ $activity->location }}
            </span>
            @endif
            @foreach($activity->tags_array as $tag)
            <span class="px-3 py-1 bg-white/10 rounded-full text-xs text-white/70">{{ $tag }}</span>
            @endforeach
        </div>

        <h1 class="font-serif text-4xl lg:text-5xl text-white leading-tight max-w-3xl">
            {{ $activity->title }}
        </h1>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

{{-- ── Content ── --}}
<section class="py-16 bg-neutral-50">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-3 lg:gap-12">

            {{-- Main content --}}
            <div class="lg:col-span-2">

                {{-- Foto utama --}}
                @if($activity->image)
                <div class="mb-8 rounded-2xl overflow-hidden shadow-lg">
                    <img src="{{ $activity->image_url }}"
                         alt="{{ $activity->title }}"
                         class="w-full max-h-96 object-cover">
                </div>
                @endif

                {{-- Ringkasan --}}
                <div class="bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm mb-6">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-1 h-5 bg-primary rounded-full"></div>
                        <span class="text-xs font-semibold text-primary uppercase tracking-widest">Ringkasan</span>
                    </div>
                    <p class="text-neutral-600 leading-relaxed">{{ $activity->description }}</p>
                </div>

                {{-- Konten detail --}}
                @if($activity->content)
                <div class="bg-white rounded-2xl p-6 border border-neutral-100 shadow-sm mb-6 prose-content">
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-1 h-5 bg-primary rounded-full"></div>
                        <span class="text-xs font-semibold text-primary uppercase tracking-widest">Detail Kegiatan</span>
                    </div>
                    <div class="text-neutral-700 leading-relaxed whitespace-pre-line text-sm">{{ $activity->content }}</div>
                </div>
                @endif

                {{-- Tags --}}
                @if(count($activity->tags_array) > 0)
                <div class="flex flex-wrap items-center gap-2 mb-8">
                    <span class="text-xs text-neutral-400 font-medium">Tag:</span>
                    @foreach($activity->tags_array as $tag)
                    <span class="px-3 py-1 bg-primary-50 text-primary text-xs font-medium rounded-full border border-primary/20">{{ $tag }}</span>
                    @endforeach
                </div>
                @endif

                {{-- Tombol kembali --}}
                <a href="{{ route('activities') }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-neutral-200 text-neutral-700 rounded-xl text-sm font-medium hover:border-primary hover:text-primary transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Kegiatan
                </a>
            </div>

            {{-- Sidebar --}}
            <aside class="mt-10 lg:mt-0 space-y-6">

                {{-- Info card --}}
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm">
                    <h3 class="font-semibold text-neutral-800 mb-4 text-sm">Informasi Kegiatan</h3>
                    <dl class="space-y-3">
                        <div class="flex gap-3">
                            <dt class="text-xs text-neutral-400 w-20 flex-shrink-0 pt-0.5">Tahun</dt>
                            <dd class="text-sm font-semibold text-primary">{{ $activity->year }}</dd>
                        </div>
                        @if($activity->location)
                        <div class="flex gap-3">
                            <dt class="text-xs text-neutral-400 w-20 flex-shrink-0 pt-0.5">Lokasi</dt>
                            <dd class="text-sm text-neutral-700">{{ $activity->location }}</dd>
                        </div>
                        @endif
                        @if(count($activity->tags_array) > 0)
                        <div class="flex gap-3">
                            <dt class="text-xs text-neutral-400 w-20 flex-shrink-0 pt-0.5">Kategori</dt>
                            <dd class="text-sm text-neutral-700">{{ implode(', ', $activity->tags_array) }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                {{-- Kegiatan terkait --}}
                @if($related->count() > 0)
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm">
                    <h3 class="font-semibold text-neutral-800 mb-4 text-sm">Kegiatan Lainnya</h3>
                    <div class="space-y-4">
                        @foreach($related as $rel)
                        @php $relSlug = $rel->slug ?: \Illuminate\Support\Str::slug($rel->title); @endphp
                        <a href="{{ route('activities.show', $relSlug) }}"
                           class="flex gap-3 group hover:bg-neutral-50 rounded-xl p-2 -mx-2 transition-colors">
                            @if($rel->image)
                            <img src="{{ $rel->image_url }}" alt="{{ $rel->title }}"
                                 class="w-16 h-12 rounded-lg object-cover flex-shrink-0 border border-neutral-100">
                            @else
                            <div class="w-16 h-12 rounded-lg bg-primary-50 flex items-center justify-center flex-shrink-0">
                                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg>
                            </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-medium text-neutral-800 group-hover:text-primary transition-colors line-clamp-2 leading-snug">{{ $rel->title }}</p>
                                <p class="text-xs text-neutral-400 mt-1">{{ $rel->year }}</p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

            </aside>
        </div>
    </div>
</section>

@endsection
