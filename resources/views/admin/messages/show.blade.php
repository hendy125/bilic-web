@extends('admin.layouts.app')
@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')
@section('page-subtitle', 'Dari: '.$message->nama.' · '.$message->created_at->format('d M Y, H:i'))

@section('content')

<div class="max-w-3xl space-y-5">

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm">
        <a href="{{ route('admin.messages.index') }}" class="text-gray-400 hover:text-primary transition-colors">Pesan Masuk</a>
        <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-700 font-medium truncate">{{ $message->subjek }}</span>
    </div>

    {{-- Message Card --}}
    <div class="admin-card p-7">
        <div class="flex items-start justify-between gap-4 mb-6">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-primary-100 rounded-full flex items-center justify-center text-primary text-lg font-bold flex-shrink-0">
                    {{ strtoupper(substr($message->nama, 0, 1)) }}
                </div>
                <div>
                    <h2 class="font-semibold text-gray-900 text-lg">{{ $message->nama }}</h2>
                    <div class="flex flex-wrap items-center gap-3 mt-1">
                        <a href="mailto:{{ $message->email }}" class="text-sm text-primary hover:underline flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            {{ $message->email }}
                        </a>
                        <span class="text-xs text-gray-400">{{ $message->created_at->format('d M Y, H:i') }} · {{ $message->created_at->diffForHumans() }}</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                @if($message->is_read)
                <span class="badge-read">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Sudah Dibaca
                </span>
                <form action="{{ route('admin.messages.unread', $message) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-gray-400 hover:text-gray-600 transition-colors">Tandai belum dibaca</button>
                </form>
                @else
                <span class="badge-unread">Belum Dibaca</span>
                <form action="{{ route('admin.messages.read', $message) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-primary hover:underline">Tandai dibaca</button>
                </form>
                @endif
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-gray-50 rounded-xl p-4">
                <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Subjek</p>
                <p class="text-gray-900 font-semibold">{{ $message->subjek }}</p>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Jenis Kolaborasi</p>
                    <p class="text-gray-700">{{ $message->jenis_label }}</p>
                </div>
                @if($message->read_at)
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-xs text-gray-400 uppercase tracking-wider font-semibold mb-1">Dibaca Pada</p>
                    <p class="text-gray-700">{{ $message->read_at->format('d M Y, H:i') }}</p>
                </div>
                @endif
            </div>

            <div class="bg-primary-50 rounded-xl p-5 border border-primary-100">
                <p class="text-xs text-primary uppercase tracking-wider font-semibold mb-3">Isi Pesan</p>
                <p class="text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $message->pesan }}</p>
            </div>
        </div>
    </div>

    {{-- Admin Notes --}}
    <div class="admin-card p-6">
        <h3 class="font-semibold text-gray-900 mb-4">Catatan Admin</h3>
        <form action="{{ route('admin.messages.notes', $message) }}" method="POST">
            @csrf
            <textarea name="admin_notes" rows="4" class="form-textarea mb-3"
                      placeholder="Tambahkan catatan internal untuk pesan ini (tidak terlihat oleh pengirim)...">{{ $message->admin_notes }}</textarea>
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                Simpan Catatan
            </button>
        </form>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.messages.index') }}" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subjek }}"
           class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
            Balas via Email
        </a>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST"
              onsubmit="return confirm('Hapus pesan ini secara permanen?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn-danger">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Hapus Pesan
            </button>
        </form>
    </div>
</div>

@endsection
