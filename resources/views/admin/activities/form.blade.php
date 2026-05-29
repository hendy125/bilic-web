@extends('admin.layouts.app')
@section('title', $activity->exists ? 'Edit Kegiatan' : 'Tambah Kegiatan')
@section('page-title', $activity->exists ? 'Edit Kegiatan' : 'Tambah Kegiatan')
@section('page-subtitle', $activity->exists ? $activity->title : 'Tambah kegiatan atau capaian BILiC baru')

@section('content')

<div class="max-w-2xl">
    <form action="{{ $activity->exists ? route('admin.activities.update', $activity) : route('admin.activities.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($activity->exists) @method('PUT') @endif

        <div class="admin-card p-6 space-y-5">
            <div>
                <label class="form-label">Judul Kegiatan <span class="text-red-400">*</span></label>
                <input type="text" name="title" value="{{ old('title', $activity->title) }}"
                       class="form-input" placeholder="Contoh: MoU Pengadilan Tinggi Bandung" required>
            </div>

            <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Tahun <span class="text-red-400">*</span></label>
                    <select name="year" class="form-input" required>
                        @for($y = date('Y'); $y >= 2003; $y--)
                        <option value="{{ $y }}" {{ old('year', $activity->year) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="form-label">Lokasi</label>
                    <input type="text" name="location" value="{{ old('location', $activity->location) }}"
                           class="form-input" placeholder="Contoh: Bandung, Jawa Barat">
                </div>
            </div>

            <div>
                <label class="form-label">Deskripsi Singkat <span class="text-red-400">*</span></label>
                <textarea name="description" rows="3" class="form-textarea" required
                          placeholder="Ringkasan singkat kegiatan (tampil di halaman daftar kegiatan)...">{{ old('description', $activity->description) }}</textarea>
                <p class="text-xs text-gray-400 mt-1">Tampil sebagai ringkasan di halaman daftar kegiatan.</p>
            </div>
        </div>
    </div>

    {{-- Konten Detail --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            Konten Detail Kegiatan
        </h3>
        <p class="text-xs text-gray-400">Konten lengkap yang tampil di halaman detail ketika pengunjung mengklik kegiatan ini. Bisa berisi laporan, hasil kegiatan, atau berita lengkap.</p>
        <div>
            <label class="form-label">Isi Konten / Laporan Kegiatan</label>
            <textarea name="content" rows="12" class="form-textarea font-mono text-sm"
                      placeholder="Tulis konten lengkap kegiatan di sini...&#10;&#10;Contoh:&#10;Kegiatan ini diselenggarakan pada tanggal ... bertempat di ...&#10;&#10;Peserta yang hadir:&#10;- ...&#10;- ...&#10;&#10;Hasil dan kesimpulan:&#10;...">{{ old('content', $activity->content) }}</textarea>
        </div>
        <div>
            <label class="form-label">Tags / Kategori</label>
            <input type="text" name="tags" value="{{ old('tags', $activity->tags) }}"
                   class="form-input" placeholder="Contoh: pelatihan, advokasi, disabilitas">
            <p class="text-xs text-gray-400 mt-1">Pisahkan dengan koma. Contoh: pelatihan, advokasi, Bandung</p>
        </div>
        <div>
            <label class="form-label">Tautan Lihat di Website</label>
            @if($activity->exists && $activity->slug)
            <a href="{{ route('activities.show', $activity->slug) }}" target="_blank"
               class="inline-flex items-center gap-2 text-sm text-primary hover:underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                /kegiatan/{{ $activity->slug }}
            </a>
            @else
            <p class="text-xs text-gray-400">URL akan dibuat otomatis setelah disimpan.</p>
            @endif
        </div>

        <div class="grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-input">
                        <option value="1" {{ old('is_active', $activity->is_active ?? 1) ? 'selected' : '' }}>Aktif (tampil di website)</option>
                        <option value="0" {{ !old('is_active', $activity->is_active ?? 1) ? 'selected' : '' }}>Draft (sembunyikan)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Urutan</label>
                    <input type="number" name="order" value="{{ old('order', $activity->order ?? 0) }}"
                           class="form-input" min="0">
                </div>
            </div>
        </div>

        {{-- Foto Kegiatan --}}
        <div class="admin-card p-6 space-y-4">
            <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                Foto Dokumentasi Kegiatan (opsional)
            </h3>
            <p class="text-xs text-gray-400">Foto akan tampil di halaman Kegiatan & Capaian website. Ukuran ideal: 800×500px.</p>

            @if($activity->image)
            <div class="space-y-2">
                <img src="{{ $activity->image_url }}" alt="{{ $activity->title }}"
                     class="h-40 rounded-xl object-cover border border-gray-200 shadow-sm">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remove_image" value="1" id="del_img" class="rounded">
                    <label for="del_img" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto ini</label>
                </div>
            </div>
            @endif

            <div>
                <label class="form-label">{{ $activity->image ? 'Ganti Foto' : 'Upload Foto' }}</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                       class="form-input p-2" id="imgInput" onchange="previewImg(this)">
                <img id="imgPreview" src="#" alt="Preview" class="hidden mt-3 h-36 rounded-xl object-cover border border-gray-200 shadow-sm">
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary px-6 py-2.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $activity->exists ? 'Simpan Perubahan' : 'Tambah Kegiatan' }}
            </button>
            <a href="{{ route('admin.activities.index') }}" class="btn-secondary px-6 py-2.5">Batal</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
function previewImg(input) {
    const prev = document.getElementById('imgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { prev.src = e.target.result; prev.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
