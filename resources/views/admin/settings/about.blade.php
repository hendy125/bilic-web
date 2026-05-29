@extends('admin.layouts.app')
@section('title', 'Edit Halaman Tentang')
@section('page-title', 'Halaman Tentang')
@section('page-subtitle', 'Edit konten halaman Tentang BILiC yang tampil di website')

@section('content')

<form action="{{ route('admin.settings.about.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-4xl">
    @csrf

    {{-- ===== TEKS HERO ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
            </div>
            Teks Background / Hero Halaman Tentang
        </h3>
        <p class="text-xs text-gray-400">Teks yang tampil di atas foto background (bagian paling atas halaman Tentang).</p>
        <div>
            <label class="form-label">Label Kecil (di atas judul)</label>
            <input type="text" name="about_hero_label"
                   value="{{ old('about_hero_label', $settings['about_hero_label'] ?? 'Tentang BILiC') }}"
                   class="form-input" placeholder="Tentang BILiC">
        </div>
        <div>
            <label class="form-label">Judul Utama Hero</label>
            <input type="text" name="about_hero_title"
                   value="{{ old('about_hero_title', $settings['about_hero_title'] ?? 'Dua Dekade Perjuangan untuk Kesetaraan') }}"
                   class="form-input" placeholder="Dua Dekade Perjuangan untuk Kesetaraan">
        </div>
        <div>
            <label class="form-label">Deskripsi / Subjudul</label>
            <textarea name="about_hero_desc" rows="2" class="form-textarea"
                      placeholder="Sejak 23 Agustus 2003, BILiC hadir sebagai garda terdepan...">{{ old('about_hero_desc', $settings['about_hero_desc'] ?? 'Sejak 23 Agustus 2003, BILiC hadir sebagai garda terdepan dalam memperjuangkan hak, kemandirian, dan martabat penyandang disabilitas di Indonesia.') }}</textarea>
        </div>
    </div>

    {{-- Sejarah & Dasar --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-primary-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            Sejarah & Pendirian
        </h3>

        <div class="grid sm:grid-cols-3 gap-5">
            <div>
                <label class="form-label">Tanggal Berdiri</label>
                <input type="text" name="about_founded"
                       value="{{ old('about_founded', $settings['about_founded'] ?? '23 Agustus 2003') }}"
                       class="form-input" placeholder="23 Agustus 2003">
            </div>
        </div>

        <div>
            <label class="form-label">Narasi Sejarah</label>
            <p class="text-xs text-gray-400 mb-1.5">Teks yang tampil di bagian "Lahir dari Keresahan, Tumbuh dengan Tekad"</p>
            <textarea name="about_history" rows="6" class="form-textarea"
                      placeholder="Berawal dari keresahan kelompok disabilitas...">{{ old('about_history', $settings['about_history'] ?? '') }}</textarea>
        </div>
    </div>

    {{-- Visi, Misi, Tujuan --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-amber-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            </div>
            Visi, Misi & Tujuan
        </h3>

        <div>
            <label class="form-label">Visi</label>
            <textarea name="about_vision" rows="3" class="form-textarea"
                      placeholder="Masyarakat Indonesia yang Inklusif...">{{ old('about_vision', $settings['about_vision'] ?? '') }}</textarea>
        </div>

        <div>
            <label class="form-label">Tujuan Umum (Goals)</label>
            <textarea name="about_goals" rows="3" class="form-textarea"
                      placeholder="Pada tahun 2030...">{{ old('about_goals', $settings['about_goals'] ?? '') }}</textarea>
        </div>

        <div>
            <label class="form-label">Misi</label>
            <p class="text-xs text-gray-400 mb-1.5">Tulis satu poin misi per baris. Setiap baris akan muncul sebagai item terpisah.</p>
            <textarea name="about_mission" rows="6" class="form-textarea font-mono text-xs"
                      placeholder="Menjadikan filosofi Independent Living sebagai dasar penguatan&#10;Mengajak masyarakat luas memahami hak penyandang disabilitas">{{ old('about_mission', $settings['about_mission'] ?? '') }}</textarea>
        </div>
    </div>

    {{-- Struktur Organisasi --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            Struktur Organisasi
        </h3>

        <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 text-xs text-blue-700">
            <strong>Format penulisan:</strong> Satu anggota per baris, pisahkan nama dan jabatan dengan tanda <code class="bg-blue-100 px-1 rounded">|</code><br>
            Contoh: <code class="bg-blue-100 px-1 rounded">Cucu Saidah|Ketua Pembina</code>
        </div>

        <div class="grid md:grid-cols-3 gap-5">
            <div>
                <label class="form-label">Daftar Pembina</label>
                <textarea name="about_pembina" rows="5" class="form-textarea font-mono text-xs"
                          placeholder="Cucu Saidah|Ketua Pembina&#10;Yudhi Dzulfadli|Anggota Pembina I">{{ old('about_pembina', $settings['about_pembina'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label">Daftar Pengawas</label>
                <textarea name="about_pengawas" rows="5" class="form-textarea font-mono text-xs"
                          placeholder="Adu Suryadini|Ketua Pengawas&#10;Faisal Rusdi|Anggota Pengawas I">{{ old('about_pengawas', $settings['about_pengawas'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label">Pengurus Harian</label>
                <textarea name="about_pengurus" rows="5" class="form-textarea font-mono text-xs"
                          placeholder="Zulhamka Julianto Kadir|Direktur BILiC">{{ old('about_pengurus', $settings['about_pengurus'] ?? '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Legalitas --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
            </div>
            Informasi Legalitas
        </h3>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Nama Yayasan</label>
                <input type="text" name="about_legal_name"
                       value="{{ old('about_legal_name', $settings['about_legal_name'] ?? '') }}"
                       class="form-input" placeholder="Yayasan Muara Hati">
            </div>
            <div>
                <label class="form-label">Notaris</label>
                <input type="text" name="about_notaris"
                       value="{{ old('about_notaris', $settings['about_notaris'] ?? '') }}"
                       class="form-input" placeholder="Ir. Sari Wahjuni, M.Sc., M.H., M.Kn.">
            </div>
            <div>
                <label class="form-label">Pengesahan Kemenkumham</label>
                <input type="text" name="about_kemenkumham"
                       value="{{ old('about_kemenkumham', $settings['about_kemenkumham'] ?? '') }}"
                       class="form-input" placeholder="AHU–0004488.AH.01.12 Tahun 2024">
            </div>
            <div>
                <label class="form-label">NPWP</label>
                <input type="text" name="about_npwp"
                       value="{{ old('about_npwp', $settings['about_npwp'] ?? '') }}"
                       class="form-input" placeholder="31.821.931.8.424.000">
            </div>
            <div>
                <label class="form-label">Nomor Rekening</label>
                <input type="text" name="about_rekening"
                       value="{{ old('about_rekening', $settings['about_rekening'] ?? '') }}"
                       class="form-input" placeholder="131-0017-2953-48">
            </div>
            <div>
                <label class="form-label">Nama Bank</label>
                <input type="text" name="about_bank"
                       value="{{ old('about_bank', $settings['about_bank'] ?? '') }}"
                       class="form-input" placeholder="Bank Mandiri KCP. Bandung Gatsu 13109">
            </div>
        </div>
    </div>


    {{-- Foto Halaman Tentang --}}
    <div class="admin-card p-6 space-y-4">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            Foto Halaman Tentang
        </h3>
        <p class="text-xs text-gray-400">Foto ini akan tampil sebagai background atau ilustrasi di bagian atas halaman Tentang. Ukuran ideal: 1920×600px (landscape lebar).</p>

        @php $aboutHeroImg = $settings["about_hero_image"] ?? null; @endphp
        @if($aboutHeroImg)
        <div class="space-y-2">
            <img src="{{ $aboutHeroImg }}" alt="Foto Tentang" class="h-36 rounded-xl object-cover border border-gray-200 shadow-sm">
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remove_about_hero_image" value="1" id="del_about_hero" class="rounded">
                <label for="del_about_hero" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto ini</label>
            </div>
        </div>
        @endif
        <div>
            <label class="form-label">{{ isset($settings["about_hero_image"]) ? "Ganti Foto" : "Upload Foto" }}</label>
            <input type="file" name="about_hero_image" accept="image/jpeg,image/png,image/webp" class="form-input p-2" id="aboutImgInput" onchange="previewAboutImg(this)">
            <img id="aboutImgPreview" src="#" alt="Preview" class="hidden mt-3 h-32 rounded-xl object-cover border border-gray-200 shadow-sm">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Simpan Semua Perubahan
        </button>
        <a href="{{ route('about') }}" target="_blank" class="btn-secondary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Lihat di Website
        </a>
    </div>
</form>


@push('scripts')
<script>
function previewAboutImg(input) {
    const prev = document.getElementById('aboutImgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { prev.src = e.target.result; prev.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
