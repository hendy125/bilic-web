@extends('admin.layouts.app')
@section('title', isset($partner->id) ? 'Edit Mitra' : 'Tambah Mitra')
@section('page-title', isset($partner->id) ? 'Edit Mitra' : 'Tambah Mitra Baru')
@section('page-subtitle', isset($partner->id) ? 'Perbarui informasi mitra' : 'Tambahkan perusahaan atau organisasi mitra baru')

@section('content')

<div class="max-w-2xl">
    <form
        action="{{ isset($partner->id) ? route('admin.partners.update', $partner) : route('admin.partners.store') }}"
        method="POST"
        enctype="multipart/form-data">
        @csrf
        @if(isset($partner->id)) @method('PUT') @endif

        {{-- Main Card --}}
        <div class="admin-card p-6 mb-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-5 pb-3 border-b border-slate-100">Informasi Mitra</h3>

            {{-- Name --}}
            <div class="mb-5">
                <label class="form-label" for="name">
                    Nama Perusahaan / Organisasi <span class="text-red-500">*</span>
                </label>
                <input type="text" id="name" name="name"
                       class="form-input @error('name') border-red-400 @enderror"
                       value="{{ old('name', $partner->name ?? '') }}"
                       placeholder="Contoh: Kementerian Sosial RI"
                       required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Website URL --}}
            <div class="mb-5">
                <label class="form-label" for="website_url">URL Website</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </div>
                    <input type="url" id="website_url" name="website_url"
                           class="form-input pl-9 @error('website_url') border-red-400 @enderror"
                           value="{{ old('website_url', $partner->website_url ?? '') }}"
                           placeholder="https://www.example.com">
                </div>
                @error('website_url')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-slate-400 mt-1">Link ini akan digunakan saat pengunjung klik logo mitra.</p>
            </div>

            {{-- Description --}}
            <div class="mb-5">
                <label class="form-label" for="description">Deskripsi Singkat</label>
                <input type="text" id="description" name="description"
                       class="form-input @error('description') border-red-400 @enderror"
                       value="{{ old('description', $partner->description ?? '') }}"
                       placeholder="Misal: Lembaga pemerintah bidang sosial"
                       maxlength="300">
                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Order & Status --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label" for="order">Urutan Tampil</label>
                    <input type="number" id="order" name="order" min="0"
                           class="form-input"
                           value="{{ old('order', $partner->order ?? 0) }}">
                    <p class="text-xs text-slate-400 mt-1">Angka kecil = tampil lebih awal.</p>
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <label class="flex items-center gap-2.5 cursor-pointer mt-2.5">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" name="is_active" value="1" id="is_active"
                               class="w-4 h-4 rounded accent-primary"
                               {{ old('is_active', $partner->is_active ?? true) ? 'checked' : '' }}>
                        <span class="text-sm text-slate-600">Aktif (tampil di website)</span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Logo Card --}}
        <div class="admin-card p-6 mb-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-1 pb-3 border-b border-slate-100">Logo Perusahaan</h3>
            <p class="text-xs text-slate-400 mb-5">Format: JPG, PNG, WebP, SVG. Maks 2MB. Disarankan rasio 3:2 atau persegi.</p>

            {{-- Current logo preview --}}
            @if(isset($partner->id) && $partner->logo)
            <div class="mb-4 p-4 bg-slate-50 rounded-xl border border-slate-200">
                <p class="text-xs text-slate-500 mb-2 font-medium">Logo Saat Ini</p>
                <div class="flex items-center gap-4">
                    <div class="w-28 h-20 bg-white rounded-lg border border-slate-200 flex items-center justify-center overflow-hidden p-2">
                        <img src="{{ $partner->logo }}" alt="{{ $partner->name }}"
                             class="max-w-full max-h-full object-contain">
                    </div>
                    <label class="flex items-center gap-2 cursor-pointer text-red-500 text-sm hover:text-red-600">
                        <input type="checkbox" name="remove_logo" value="1" id="remove_logo" class="w-4 h-4 accent-red-500">
                        Hapus logo ini
                    </label>
                </div>
            </div>
            @endif

            {{-- Upload new logo --}}
            <div>
                <label class="form-label" for="logo">
                    {{ isset($partner->id) && $partner->logo ? 'Ganti Logo' : 'Upload Logo' }}
                </label>
                <div class="relative border-2 border-dashed border-slate-200 rounded-xl p-6 hover:border-primary transition-colors cursor-pointer"
                     id="logo-drop-zone">
                    <input type="file" name="logo" id="logo" accept="image/*"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                           onchange="previewLogo(this)">
                    <div class="text-center" id="logo-placeholder">
                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                            <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <p class="text-sm text-slate-500">Klik atau drag gambar ke sini</p>
                        <p class="text-xs text-slate-400 mt-1">JPG, PNG, WebP, SVG — maks 2MB</p>
                    </div>
                    <div id="logo-preview" class="hidden text-center">
                        <img id="logo-preview-img" src="" alt="Preview"
                             class="max-h-24 max-w-full object-contain mx-auto rounded-lg mb-2">
                        <p class="text-xs text-slate-500" id="logo-preview-name"></p>
                    </div>
                </div>
                @error('logo')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ isset($partner->id) ? 'Simpan Perubahan' : 'Tambah Mitra' }}
            </button>
            <a href="{{ route('admin.partners.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
function previewLogo(input) {
    const placeholder = document.getElementById('logo-placeholder');
    const preview     = document.getElementById('logo-preview');
    const previewImg  = document.getElementById('logo-preview-img');
    const previewName = document.getElementById('logo-preview-name');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src  = e.target.result;
            previewName.textContent = input.files[0].name;
            placeholder.classList.add('hidden');
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
