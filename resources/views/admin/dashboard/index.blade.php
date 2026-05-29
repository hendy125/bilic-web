@extends('admin.layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data & aksi cepat website BILiC')

@section('content')

{{-- Stats Grid --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @php
        $statCards = [
            ['label'=>'Total Program',     'value'=>$stats['programs'],        'icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'bg'=>'bg-teal-50', 'icon_color'=>'text-teal-600', 'border'=>'border-teal-100', 'link'=>route('admin.programs.index')],
            ['label'=>'Total Kegiatan',    'value'=>$stats['activities'],      'icon'=>'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', 'bg'=>'bg-blue-50', 'icon_color'=>'text-blue-600', 'border'=>'border-blue-100', 'link'=>route('admin.activities.index')],
            ['label'=>'Total Pesan',       'value'=>$stats['messages_total'],  'icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'bg'=>'bg-purple-50', 'icon_color'=>'text-purple-600', 'border'=>'border-purple-100', 'link'=>route('admin.messages.index')],
            ['label'=>'Pesan Belum Dibaca','value'=>$stats['messages_unread'], 'icon'=>'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', 'bg'=>'bg-amber-50', 'icon_color'=>'text-amber-600', 'border'=>'border-amber-100', 'link'=>route('admin.messages.index', ['filter'=>'unread'])],
        ];
    @endphp

    @foreach($statCards as $card)
    <a href="{{ $card['link'] }}"
       class="admin-card p-5 flex items-center gap-4 hover:shadow-md transition-all group {{ $card['border'] }} border">
        <div class="w-11 h-11 rounded-xl flex items-center justify-center flex-shrink-0 {{ $card['bg'] }} {{ $card['icon_color'] }} group-hover:scale-105 transition-transform">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['icon'] }}"/>
            </svg>
        </div>
        <div>
            <p class="text-2xl font-serif font-bold text-slate-900 leading-none">{{ $card['value'] }}</p>
            <p class="text-xs text-slate-500 mt-1">{{ $card['label'] }}</p>
        </div>
    </a>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-5 mb-5">

    {{-- Recent Messages --}}
    <div class="admin-card p-5 lg:col-span-2">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                Pesan Terbaru
            </h2>
            <a href="{{ route('admin.messages.index') }}" class="text-xs text-primary hover:underline font-medium">Lihat semua →</a>
        </div>

        @if($recentMessages->isEmpty())
        <div class="text-center py-10 text-slate-400">
            <svg class="w-10 h-10 mx-auto mb-2 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
            <p class="text-sm">Belum ada pesan masuk</p>
        </div>
        @else
        <div class="space-y-1">
            @foreach($recentMessages as $msg)
            <a href="{{ route('admin.messages.show', $msg) }}"
               class="flex items-start gap-3 p-3 rounded-xl hover:bg-slate-50 transition-colors group {{ !$msg->is_read ? 'bg-amber-50/60' : '' }}">
                <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0 text-primary text-xs font-bold mt-0.5">
                    {{ strtoupper(substr($msg->nama, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $msg->nama }}</p>
                        @if(!$msg->is_read)
                        <span class="w-2 h-2 bg-amber-400 rounded-full flex-shrink-0"></span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 truncate">{{ $msg->subjek }}</p>
                    <p class="text-xs text-slate-400 mt-0.5">{{ $msg->created_at->diffForHumans() }}</p>
                </div>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-primary transition-colors flex-shrink-0 mt-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Recent Activities --}}
    <div class="admin-card p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-semibold text-slate-900 flex items-center gap-2">
                <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                Kegiatan Terbaru
            </h2>
            <a href="{{ route('admin.activities.index') }}" class="text-xs text-primary hover:underline font-medium">Kelola →</a>
        </div>

        @if($recentActivities->isEmpty())
        <div class="text-center py-10 text-slate-400 text-sm">Belum ada kegiatan</div>
        @else
        <div class="space-y-2">
            @foreach($recentActivities as $act)
            <div class="flex items-start gap-3 p-2.5 rounded-xl hover:bg-slate-50 transition-colors">
                <span class="text-xs font-bold text-primary bg-primary-50 px-2 py-1 rounded-lg flex-shrink-0">{{ $act->year }}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium text-slate-800 truncate leading-snug">{{ $act->title }}</p>
                    <p class="text-xs text-slate-400">{{ $act->location }}</p>
                </div>
                @if(!$act->is_active)
                <span class="text-xs text-slate-400 bg-slate-100 px-2 py-0.5 rounded-full flex-shrink-0">Draft</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

{{-- Quick Actions --}}
<div class="admin-card p-5">
    <h2 class="font-semibold text-slate-900 mb-4 flex items-center gap-2">
        <svg class="w-4 h-4 text-teal-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
        </svg>
        Aksi Cepat
    </h2>
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
        @php
        $quickActions = [
            ['href'=>route('admin.programs.create'),   'label'=>'Tambah Program',   'bg'=>'bg-teal-50 hover:bg-teal-100',   'color'=>'text-teal-700',   'icon'=>'M12 4v16m8-8H4'],
            ['href'=>route('admin.activities.create'),  'label'=>'Tambah Kegiatan',  'bg'=>'bg-blue-50 hover:bg-blue-100',   'color'=>'text-blue-700',   'icon'=>'M12 4v16m8-8H4'],
            ['href'=>route('admin.settings.home'),      'label'=>'Edit Beranda',      'bg'=>'bg-violet-50 hover:bg-violet-100','color'=>'text-violet-700', 'icon'=>'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'],
            ['href'=>route('admin.settings.about'),     'label'=>'Edit Tentang',      'bg'=>'bg-amber-50 hover:bg-amber-100', 'color'=>'text-amber-700',  'icon'=>'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z'],
            ['href'=>route('admin.settings.contact'),   'label'=>'Edit Kontak',       'bg'=>'bg-rose-50 hover:bg-rose-100',   'color'=>'text-rose-700',   'icon'=>'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
            ['href'=>route('admin.messages.index'),     'label'=>'Pesan Masuk',       'bg'=>'bg-purple-50 hover:bg-purple-100','color'=>'text-purple-700', 'icon'=>'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
        ];
        @endphp

        @foreach($quickActions as $action)
        <a href="{{ $action['href'] }}"
           class="flex flex-col items-center justify-center gap-2.5 p-4 rounded-xl text-center transition-all group {{ $action['bg'] }}">
            <div class="w-10 h-10 rounded-xl bg-white/70 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform {{ $action['color'] }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $action['icon'] }}"/>
                </svg>
            </div>
            <span class="text-xs font-semibold {{ $action['color'] }} leading-tight">{{ $action['label'] }}</span>
        </a>
        @endforeach
    </div>
</div>

@endsection
