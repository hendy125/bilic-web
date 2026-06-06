@extends('admin.layouts.app')
@section('title', 'Mitra Kami')
@section('page-title', 'Mitra Kami')
@section('page-subtitle', 'Kelola daftar mitra dan logo perusahaan')

@section('content')

<div class="flex items-center justify-between mb-6">
    <div>
        <p class="text-sm text-slate-500">Total: <strong class="text-slate-700">{{ $partners->count() }}</strong> mitra</p>
    </div>
    <a href="{{ route('admin.partners.create') }}" class="btn-primary">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Mitra
    </a>
</div>

{{-- Empty State --}}
@if($partners->isEmpty())
<div class="admin-card p-16 text-center">
    <div class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
        <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
        </svg>
    </div>
    <h3 class="font-semibold text-slate-700 mb-1">Belum ada mitra</h3>
    <p class="text-sm text-slate-400 mb-5">Tambahkan mitra pertama Anda.</p>
    <a href="{{ route('admin.partners.create') }}" class="btn-primary">Tambah Mitra</a>
</div>
@else

{{-- Partners Table --}}
<div class="admin-card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-slate-100 bg-slate-50/60">
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider w-10">#</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Logo</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Perusahaan</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden md:table-cell">Website</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider hidden lg:table-cell">Deskripsi</th>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-slate-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody id="partners-list">
                @foreach($partners as $index => $partner)
                <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors partner-row" data-id="{{ $partner->id }}">
                    {{-- Order handle --}}
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <span class="drag-handle cursor-grab text-slate-300 hover:text-slate-500 transition-colors" title="Drag untuk ubah urutan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"/>
                                </svg>
                            </span>
                            <span class="text-xs text-slate-400">{{ $index + 1 }}</span>
                        </div>
                    </td>

                    {{-- Logo --}}
                    <td class="px-5 py-3">
                        <div class="w-14 h-10 rounded-lg bg-slate-100 flex items-center justify-center overflow-hidden border border-slate-200">
                            @if($partner->logo)
                                <img src="{{ $partner->logo }}" alt="{{ $partner->name }}"
                                     class="max-w-full max-h-full object-contain p-1">
                            @else
                                <span class="text-xs font-bold text-slate-400">
                                    {{ strtoupper(substr($partner->name, 0, 2)) }}
                                </span>
                            @endif
                        </div>
                    </td>

                    {{-- Name --}}
                    <td class="px-5 py-3">
                        <span class="font-semibold text-slate-800">{{ $partner->name }}</span>
                    </td>

                    {{-- Website --}}
                    <td class="px-5 py-3 hidden md:table-cell">
                        @if($partner->website_url)
                            <a href="{{ $partner->website_url }}" target="_blank"
                               class="text-primary hover:text-primary-dark text-xs flex items-center gap-1 max-w-[180px] truncate">
                                <svg class="w-3 h-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                {{ parse_url($partner->website_url, PHP_URL_HOST) ?? $partner->website_url }}
                            </a>
                        @else
                            <span class="text-slate-300 text-xs">—</span>
                        @endif
                    </td>

                    {{-- Description --}}
                    <td class="px-5 py-3 hidden lg:table-cell">
                        <span class="text-slate-500 text-xs">
                            {{ $partner->description ? Str::limit($partner->description, 60) : '—' }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td class="px-5 py-3">
                        @if($partner->is_active)
                            <span class="badge-read">Aktif</span>
                        @else
                            <span class="badge-unread">Non-aktif</span>
                        @endif
                    </td>

                    {{-- Actions --}}
                    <td class="px-5 py-3">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('admin.partners.edit', $partner) }}" class="btn-secondary !py-1.5 !px-3 !text-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Edit
                            </a>
                            <form action="{{ route('admin.partners.destroy', $partner) }}" method="POST"
                                  onsubmit="return confirm('Hapus mitra {{ addslashes($partner->name) }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-danger !py-1.5 !px-3 !text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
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
    <div class="px-5 py-3 bg-slate-50/50 border-t border-slate-100 text-xs text-slate-400 flex items-center gap-1">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Drag baris untuk mengubah urutan tampilan di website.
    </div>
</div>

@endif

{{-- View public page link --}}
<div class="mt-4 flex justify-end">
    <a href="{{ route('partners') }}" target="_blank"
       class="inline-flex items-center gap-1.5 text-xs text-slate-400 hover:text-primary transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
        Lihat halaman Mitra di website
    </a>
</div>

@endsection

@push('scripts')
<script>
// Drag-and-drop ordering (simple, vanilla JS)
(function () {
    const list = document.getElementById('partners-list');
    if (!list) return;

    let dragging = null;

    list.querySelectorAll('.partner-row').forEach(row => {
        row.setAttribute('draggable', 'true');

        row.addEventListener('dragstart', e => {
            dragging = row;
            setTimeout(() => row.classList.add('opacity-40'), 0);
        });

        row.addEventListener('dragend', () => {
            row.classList.remove('opacity-40');
            dragging = null;
            saveOrder();
        });

        row.addEventListener('dragover', e => {
            e.preventDefault();
            const bounding = row.getBoundingClientRect();
            const offset   = bounding.y + (bounding.height / 2);
            if (dragging && dragging !== row) {
                if (e.clientY - offset > 0) {
                    list.insertBefore(dragging, row.nextSibling);
                } else {
                    list.insertBefore(dragging, row);
                }
            }
        });
    });

    function saveOrder() {
        const ids = [...list.querySelectorAll('.partner-row')].map(r => r.dataset.id);
        fetch('{{ route('admin.partners.order') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ order: ids })
        });
    }
})();
</script>
@endpush
