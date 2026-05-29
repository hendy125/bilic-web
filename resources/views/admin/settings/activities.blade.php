@extends('admin.layouts.app')
@section('title', 'Edit Halaman Kegiatan')
@section('page-title', 'Halaman Kegiatan & Capaian')
@section('page-subtitle', 'Edit tampilan hero background halaman Kegiatan & Capaian')

@section('content')

<form action="{{ route('admin.settings.activities.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-3xl">
    @csrf

    {{-- ===== TEKS HERO ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
            </div>
            Teks Background / Hero Halaman Kegiatan
        </h3>
        <p class="text-xs text-gray-400">Teks yang tampil di atas foto background (bagian paling atas halaman Kegiatan & Capaian).</p>
        <div>
            <label class="form-label">Label Kecil (di atas judul)</label>
            <input type="text" name="activities_hero_label"
                   value="{{ old('activities_hero_label', $settings['activities_hero_label'] ?? 'Kegiatan & Capaian') }}"
                   class="form-input" placeholder="Kegiatan & Capaian">
        </div>
        <div>
            <label class="form-label">Judul Utama Hero</label>
            <input type="text" name="activities_hero_title"
                   value="{{ old('activities_hero_title', $settings['activities_hero_title'] ?? 'Jejak Perjuangan Dua Dekade') }}"
                   class="form-input" placeholder="Jejak Perjuangan Dua Dekade">
        </div>
        <div>
            <label class="form-label">Deskripsi / Subjudul</label>
            <textarea name="activities_hero_desc" rows="2" class="form-textarea"
                      placeholder="Dokumentasi perjalanan dan capaian BILiC...">{{ old('activities_hero_desc', $settings['activities_hero_desc'] ?? '') }}</textarea>
        </div>
    </div>

    {{-- Background Halaman Kegiatan --}}
    <div class="admin-card p-6 space-y-4">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            Background Halaman Kegiatan & Capaian
        </h3>
        <p class="text-xs text-gray-400">Foto ini akan tampil sebagai background di bagian hero atas halaman Kegiatan & Capaian. Ukuran ideal: 1920×600px (landscape lebar).</p>

        @php $activitiesHeroBg = $settings['activities_hero_bg'] ?? null; @endphp
        @if($activitiesHeroBg)
        <div class="space-y-2">
            <img src="{{ $activitiesHeroBg }}" alt="Background Kegiatan" class="h-36 rounded-xl object-cover border border-gray-200 shadow-sm w-full">
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remove_activities_hero_bg" value="1" id="del_activities_bg" class="rounded">
                <label for="del_activities_bg" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto ini</label>
            </div>
        </div>
        @endif

        <div>
            <label class="form-label">{{ $activitiesHeroBg ? 'Ganti Background' : 'Upload Background' }}</label>
            <input type="file" name="activities_hero_bg" accept="image/jpeg,image/png,image/webp"
                   class="form-input p-2" id="activitiesBgInput" onchange="previewActivitiesBg(this)">
            <img id="activitiesBgPreview" src="#" alt="Preview" class="hidden mt-3 h-32 rounded-xl object-cover border border-gray-200 shadow-sm">
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-700">
            <strong>Info:</strong> Jika tidak ada foto yang diupload, halaman akan menggunakan background gradien default (hitam ke hijau teal).
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Perubahan
        </button>
        <a href="{{ route('activities') }}" target="_blank" class="btn-secondary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat di Website
        </a>
    </div>
</form>

@push('scripts')
<script>
function previewActivitiesBg(input) {
    const prev = document.getElementById('activitiesBgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { prev.src = e.target.result; prev.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
