@extends('admin.layouts.app')
@section('title', 'Pesan Masuk')
@section('page-title', 'Pesan Masuk')
@section('page-subtitle', 'Pesan dari pengunjung website BILiC')

@section('content')

{{-- Filter & Search --}}
<div class="flex flex-wrap items-center gap-3 mb-5">
    <div class="flex bg-white border border-gray-200 rounded-xl overflow-hidden text-sm">
        @foreach([''=>'Semua', 'unread'=>'Belum Dibaca', 'read'=>'Sudah Dibaca'] as $f => $label)
        <a href="{{ route('admin.messages.index', array_filter(['filter'=>$f, 'search'=>request('search')])) }}"
           class="px-4 py-2 font-medium transition-colors {{ request('filter') === $f ? 'bg-primary text-white' : 'text-gray-600 hover:bg-gray-50' }}">
            {{ $label }}
            @if($f === 'unread' && $unreadCount > 0)
            <span class="ml-1.5 bg-amber-400 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full">{{ $unreadCount }}</span>
            @endif
        </a>
        @endforeach
    </div>

    <form class="flex-1 max-w-xs" method="GET" action="{{ route('admin.messages.index') }}">
        <input type="hidden" name="filter" value="{{ request('filter') }}">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari nama, email, subjek..."
                   class="form-input pl-9 py-2">
        </div>
    </form>

    <span class="text-sm text-gray-400 ml-auto">{{ $messages->total() }} pesan</span>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto -webkit-overflow-scrolling-touch">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengirim</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Subjek</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Jenis</th>
                <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($messages as $msg)
            <tr class="hover:bg-gray-50 transition-colors {{ !$msg->is_read ? 'bg-amber-50/30' : '' }}">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0 text-primary text-xs font-bold">
                            {{ strtoupper(substr($msg->nama, 0, 1)) }}
                        </div>
                        <div>
                            <div class="flex items-center gap-1.5">
                                <p class="font-semibold text-gray-900 text-sm">{{ $msg->nama }}</p>
                                @if(!$msg->is_read)
                                <span class="w-2 h-2 bg-amber-400 rounded-full flex-shrink-0"></span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400">{{ $msg->email }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 hidden md:table-cell">
                    <p class="text-gray-700 truncate max-w-[200px]">{{ $msg->subjek }}</p>
                    <p class="text-xs text-gray-400">{{ $msg->created_at->format('d M Y, H:i') }}</p>
                </td>
                <td class="px-5 py-4 hidden lg:table-cell">
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded-lg">{{ $msg->jenis_label }}</span>
                </td>
                <td class="px-5 py-4 text-center">
                    @if($msg->is_read)
                    <span class="badge-read">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Dibaca
                    </span>
                    @else
                    <span class="badge-unread">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Baru
                    </span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.messages.show', $msg) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-primary-50 text-primary rounded-lg text-xs font-medium hover:bg-primary-100">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            Baca
                        </a>
                        <form action="{{ route('admin.messages.destroy', $msg) }}" method="POST"
                              onsubmit="return confirm('Hapus pesan dari {{ addslashes($msg->nama) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    </div>
    @if($messages->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
        </svg>
        <p class="text-sm">Tidak ada pesan{{ request('filter') || request('search') ? ' yang sesuai filter' : '' }}.</p>
    </div>
    @endif
</div>

@if($messages->hasPages())
<div class="mt-5">{{ $messages->links() }}</div>
@endif

@endsection
