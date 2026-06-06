@extends('admin.layouts.app')
@section('title', 'Edit Halaman Mitra Kami')
@section('page-title', 'Halaman Mitra Kami')
@section('page-subtitle', 'Edit teks, background, dan konten halaman Mitra Kami')

@section('content')

<form action="{{ route('admin.settings.partners.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-3xl">
    @csrf

    {{-- ===== HERO SECTION ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2 text-sm">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                </svg>
            </div>
            Teks Hero (Bagian Atas Halaman)
        </h3>
        <p class="text-xs text-slate-400">Teks yang tampil di bagian paling atas halaman Mitra Kami, di atas foto background.</p>

        <div>
            <label class="form-label">Judul Utama Hero</label>
            <input type="text" name="partners_hero_title"
                   value="{{ old('partners_hero_title', $settings['partners_hero_title'] ?? 'Mitra Kami') }}"
                   class="form-input @error('partners_hero_title') border-red-400 @enderror"
                   placeholder="Mitra Kami">
            @error('partners_hero_title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="form-label">Deskripsi Hero</label>
            <textarea name="partners_hero_desc" rows="3"
                      class="form-textarea @error('partners_hero_desc') border-red-400 @enderror"
                      placeholder="BILiC berkolaborasi dengan berbagai organisasi, lembaga, dan perusahaan...">{{ old('partners_hero_desc', $settings['partners_hero_desc'] ?? '') }}</textarea>
            @error('partners_hero_desc')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- ===== BACKGROUND HERO ===== --}}
    <div class="admin-card p-6 space-y-4">
        <h3 class="font-semibold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2 text-sm">
            <div class="w-6 h-6 bg-pink-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            Background Hero
        </h3>
        <p class="text-xs text-slate-400">Foto yang tampil sebagai latar di bagian atas halaman. Ukuran ideal: 1920×600px (landscape lebar). Format: JPG, PNG, WebP. Maks 4MB.</p>

        @php $heroBg = $settings['partners_hero_bg'] ?? null; @endphp
        @if($heroBg)
        <div class="space-y-2">
            <p class="text-xs font-medium text-slate-500">Background Saat Ini</p>
            <img src="{{ $heroBg }}" alt="Background Mitra" class="h-36 w-full rounded-xl object-cover border border-slate-200 shadow-sm">
            <label class="flex items-center gap-2 cursor-pointer mt-1">
                <input type="checkbox" name="remove_partners_hero_bg" value="1" class="rounded accent-red-500">
                <span class="text-xs text-red-500 font-medium">Hapus foto ini</span>
            </label>
        </div>
        @endif

        <div>
            <label class="form-label">{{ $heroBg ? 'Ganti Background' : 'Upload Background' }}</label>
            <div class="relative border-2 border-dashed border-slate-200 rounded-xl p-5 hover:border-primary transition-colors cursor-pointer">
                <input type="file" name="partners_hero_bg" accept="image/jpeg,image/png,image/webp"
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                       id="heroBgInput" onchange="previewHeroBg(this)">
                <div id="heroBgPlaceholder" class="text-center">
                    <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center mx-auto mb-2">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-sm text-slate-500">Klik atau drag gambar ke sini</p>
                    <p class="text-xs text-slate-400 mt-1">JPG, PNG, WebP — maks 4MB</p>
                </div>
                <div id="heroBgPreviewWrap" class="hidden text-center">
                    <img id="heroBgPreview" src="#" alt="Preview" class="max-h-32 mx-auto rounded-xl object-cover mb-1">
                    <p class="text-xs text-slate-400" id="heroBgFileName"></p>
                </div>
            </div>
        </div>

        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-700">
            <strong>Info:</strong> Jika tidak ada foto yang diupload, halaman akan menggunakan background gradien default (hitam ke teal).
        </div>
    </div>

    {{-- ===== SECTION GRID MITRA ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2 text-sm">
            <div class="w-6 h-6 bg-indigo-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-3.5 h-3.5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                </svg>
            </div>
            Teks Section Grid Mitra
        </h3>
        <p class="text-xs text-slate-400">Judul dan deskripsi yang tampil di atas grid logo-logo mitra.</p>

        <div>
            <label class="form-label">Judul Section</label>
            <input type="text" name="partners_section_title"
                   value="{{ old('partners_section_title', $settings['partners_section_title'] ?? 'Organisasi & Lembaga Mitra') }}"
                   class="form-input @error('partners_section_title') border-red-400 @enderror"
                   placeholder="Organisasi & Lembaga Mitra">
            @error('partners_section_title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="form-label">Deskripsi Section <span class="text-slate-400 font-normal">(opsional)</span></label>
            <textarea name="partners_section_desc" rows="2"
                      class="form-textarea @error('partners_section_desc') border-red-400 @enderror"
                      placeholder="Deskripsi singkat tentang mitra BILiC...">{{ old('partners_section_desc', $settings['partners_section_desc'] ?? '') }}</textarea>
            @error('partners_section_desc')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- ===== CTA SECTION ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-slate-800 border-b border-slate-100 pb-3 flex items-center gap-2 text-sm">
            <div class="w-6 h-6 bg-amber-100 rounded-lg flex items-center justify-center flex-shrink-0">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            Teks CTA "Bergabung Bersama Kami"
        </h3>
        <p class="text-xs text-slate-400">Teks di bagian bawah halaman, kotak berwarna hijau yang mengajak organisasi baru bergabung.</p>

        <div>
            <label class="form-label">Judul CTA</label>
            <input type="text" name="partners_cta_title"
                   value="{{ old('partners_cta_title', $settings['partners_cta_title'] ?? 'Bergabung Bersama Kami?') }}"
                   class="form-input @error('partners_cta_title') border-red-400 @enderror"
                   placeholder="Bergabung Bersama Kami?">
            @error('partners_cta_title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label class="form-label">Deskripsi CTA</label>
            <textarea name="partners_cta_desc" rows="2"
                      class="form-textarea @error('partners_cta_desc') border-red-400 @enderror"
                      placeholder="Kami terbuka untuk kolaborasi dengan berbagai pihak...">{{ old('partners_cta_desc', $settings['partners_cta_desc'] ?? '') }}</textarea>
            @error('partners_cta_desc')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
    </div>

    {{-- ===== ACTIONS ===== --}}
    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Perubahan
        </button>
        <a href="{{ route('partners') }}" target="_blank" class="btn-secondary">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat di Website
        </a>
    </div>
</form>

@endsection

@push('scripts')
<script>
function previewHeroBg(input) {
    const placeholder = document.getElementById('heroBgPlaceholder');
    const previewWrap = document.getElementById('heroBgPreviewWrap');
    const previewImg  = document.getElementById('heroBgPreview');
    const fileName    = document.getElementById('heroBgFileName');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            previewImg.src      = e.target.result;
            fileName.textContent = input.files[0].name;
            placeholder.classList.add('hidden');
            previewWrap.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
