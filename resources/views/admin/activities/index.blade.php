@extends('admin.layouts.app')
@section('title', 'Kelola Kegiatan')
@section('page-title', 'Kegiatan & Capaian')
@section('page-subtitle', 'Kelola daftar kegiatan dan success story BILiC')

@section('content')

<div class="flex flex-wrap items-center justify-between gap-3 mb-5">
    <p class="text-sm text-gray-500">{{ $activities->total() }} kegiatan terdaftar</p>
    <a href="{{ route('admin.activities.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Tambah Kegiatan
    </a>
</div>

<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto -webkit-overflow-scrolling-touch">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100">
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kegiatan</th>
                <th class="text-left px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden lg:table-cell">Lokasi</th>
                <th class="text-center px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="text-right px-5 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach($activities as $act)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-5 py-4">
                    <div class="flex items-center gap-3">
                        <span class="text-xs font-bold text-primary bg-primary-50 px-2 py-1 rounded-lg flex-shrink-0">{{ $act->year }}</span>
                        <div>
                            <p class="font-medium text-gray-900 line-clamp-1">{{ $act->title }}</p>
                            <p class="text-xs text-gray-400 line-clamp-1 mt-0.5">{{ Str::limit($act->description, 70) }}</p>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-4 text-gray-500 text-xs hidden lg:table-cell">{{ $act->location ?? '—' }}</td>
                <td class="px-5 py-4 text-center">
                    @if($act->is_active)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Aktif
                    </span>
                    @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 text-gray-500 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-gray-400 rounded-full"></span> Draft
                    </span>
                    @endif
                </td>
                <td class="px-5 py-4">
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('admin.activities.edit', $act) }}"
                           class="inline-flex items-center gap-1 px-3 py-1.5 bg-primary-50 text-primary rounded-lg text-xs font-medium hover:bg-primary-100">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            Edit
                        </a>
                        <form action="{{ route('admin.activities.destroy', $act) }}" method="POST"
                              onsubmit="return confirm('Hapus kegiatan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-xs font-medium hover:bg-red-100">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    </div>
    @if($activities->isEmpty())
    <div class="text-center py-16 text-gray-400">
        <p class="text-sm">Belum ada kegiatan. <a href="{{ route('admin.activities.create') }}" class="text-primary hover:underline">Tambah sekarang</a></p>
    </div>
    @endif
</div>

@if($activities->hasPages())
<div class="mt-5">{{ $activities->links() }}</div>
@endif

@endsection
