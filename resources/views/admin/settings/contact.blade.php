@extends('admin.layouts.app')
@section('title', 'Edit Info Kontak')
@section('page-title', 'Info Kontak')
@section('page-subtitle', 'Edit informasi kontak yang tampil di website dan footer')

@section('content')

<form action="{{ route('admin.settings.contact.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-3xl">
    @csrf

    {{-- ===== TEKS HERO ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/></svg>
            </div>
            Teks Background / Hero Halaman Kontak
        </h3>
        <p class="text-xs text-gray-400">Teks yang tampil di atas foto background (bagian paling atas halaman Kontak).</p>
        <div>
            <label class="form-label">Label Kecil (di atas judul)</label>
            <input type="text" name="contact_hero_label"
                   value="{{ old('contact_hero_label', $settings['contact_hero_label'] ?? 'Hubungi Kami') }}"
                   class="form-input" placeholder="Hubungi Kami">
        </div>
        <div>
            <label class="form-label">Judul Utama Hero</label>
            <input type="text" name="contact_hero_title"
                   value="{{ old('contact_hero_title', $settings['contact_hero_title'] ?? 'Mari Berkolaborasi untuk Perubahan') }}"
                   class="form-input" placeholder="Mari Berkolaborasi untuk Perubahan">
        </div>
        <div>
            <label class="form-label">Deskripsi / Subjudul</label>
            <textarea name="contact_hero_desc" rows="2" class="form-textarea"
                      placeholder="Kami siap menjawab pertanyaan Anda...">{{ old('contact_hero_desc', $settings['contact_hero_desc'] ?? '') }}</textarea>
        </div>
    </div>

    {{-- Telepon & Email --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-primary-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
            </div>
            Telepon & Email
        </h3>

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Nomor Telepon</label>
                <input type="text" name="contact_phone"
                       value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                       class="form-input" placeholder="+62 811-2111-226">
                <p class="text-xs text-gray-400 mt-1">Format tampilan (contoh: +62 811-2111-226)</p>
            </div>
            <div>
                <label class="form-label">Nomor WhatsApp</label>
                <input type="text" name="contact_whatsapp"
                       value="{{ old('contact_whatsapp', $settings['contact_whatsapp'] ?? '') }}"
                       class="form-input" placeholder="628112111226">
                <p class="text-xs text-gray-400 mt-1">Tanpa tanda + atau spasi (untuk link wa.me)</p>
            </div>
            <div>
                <label class="form-label">Email Utama</label>
                <input type="email" name="contact_email"
                       value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                       class="form-input" placeholder="info@bilic-indonesia.org">
            </div>
            <div>
                <label class="form-label">Email Alternatif</label>
                <input type="email" name="contact_email2"
                       value="{{ old('contact_email2', $settings['contact_email2'] ?? '') }}"
                       class="form-input" placeholder="bilicopdis@gmail.com">
            </div>
            <div>
                <label class="form-label">Website</label>
                <input type="text" name="contact_website"
                       value="{{ old('contact_website', $settings['contact_website'] ?? '') }}"
                       class="form-input" placeholder="www.bilic-indonesia.org">
            </div>
        </div>
    </div>

    {{-- Alamat --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            Alamat & Lokasi
        </h3>

        <div>
            <label class="form-label">Alamat Kantor</label>
            <p class="text-xs text-gray-400 mb-1.5">Gunakan Enter untuk baris baru, teks akan tampil persis seperti yang diketik.</p>
            <textarea name="contact_address" rows="4" class="form-textarea"
                      placeholder="Jalan Bumi Asih 2C&#10;Kel. Cipamokolan, Kec. Rancasari&#10;Kota Bandung, Jawa Barat">{{ old('contact_address', $settings['contact_address'] ?? '') }}</textarea>
        </div>

        <div>
            <label class="form-label">URL Google Maps</label>
            <input type="text" name="contact_maps_url"
                   value="{{ old('contact_maps_url', $settings['contact_maps_url'] ?? '') }}"
                   class="form-input" placeholder="https://maps.google.com/?q=...">
            @if(!empty($settings['contact_maps_url']))
            <a href="{{ $settings['contact_maps_url'] }}" target="_blank" class="text-xs text-primary hover:underline mt-1 inline-block">
                → Buka link maps saat ini
            </a>
            @endif
        </div>
    </div>

    {{-- Media Sosial --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
            </div>
            Media Sosial
        </h3>

        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Instagram</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 border border-r-0 border-gray-200 bg-gray-50 text-gray-400 rounded-l-xl text-sm">@</span>
                    <input type="text" name="contact_instagram"
                           value="{{ old('contact_instagram', $settings['contact_instagram'] ?? '') }}"
                           class="form-input rounded-l-none" placeholder="bilic_indonesia">
                </div>
            </div>
            <div>
                <label class="form-label">Facebook</label>
                <div class="flex">
                    <span class="inline-flex items-center px-3 border border-r-0 border-gray-200 bg-gray-50 text-gray-400 rounded-l-xl text-sm text-xs">/</span>
                    <input type="text" name="contact_facebook"
                           value="{{ old('contact_facebook', $settings['contact_facebook'] ?? '') }}"
                           class="form-input rounded-l-none" placeholder="BILiCIndonesia">
                </div>
            </div>
        </div>
    </div>

    {{-- Rekening Donasi --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-amber-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </div>
            Rekening Donasi
        </h3>

        <div class="grid sm:grid-cols-3 gap-5">
            <div>
                <label class="form-label">Nomor Rekening</label>
                <input type="text" name="contact_rekening"
                       value="{{ old('contact_rekening', $settings['contact_rekening'] ?? '') }}"
                       class="form-input" placeholder="131-0017-2953-48">
            </div>
            <div>
                <label class="form-label">Atas Nama</label>
                <input type="text" name="contact_atas_nama"
                       value="{{ old('contact_atas_nama', $settings['contact_atas_nama'] ?? '') }}"
                       class="form-input" placeholder="Yayasan Muara Hati">
            </div>
            <div>
                <label class="form-label">Nama Bank</label>
                <input type="text" name="contact_bank"
                       value="{{ old('contact_bank', $settings['contact_bank'] ?? '') }}"
                       class="form-input" placeholder="Bank Mandiri KCP. Bandung Gatsu">
            </div>
        </div>
    </div>

    {{-- Background Halaman Kontak --}}
    <div class="admin-card p-6 space-y-4">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            Background Halaman Kontak
        </h3>
        <p class="text-xs text-gray-400">Foto ini akan tampil sebagai background di bagian atas halaman Kontak. Ukuran ideal: 1920×600px (landscape lebar).</p>

        @php $contactHeroBg = $settings['contact_hero_bg'] ?? null; @endphp
        @if($contactHeroBg)
        <div class="space-y-2">
            <img src="{{ $contactHeroBg }}" alt="Background Kontak" class="h-36 rounded-xl object-cover border border-gray-200 shadow-sm">
            <div class="flex items-center gap-2">
                <input type="checkbox" name="remove_contact_hero_bg" value="1" id="del_contact_bg" class="rounded">
                <label for="del_contact_bg" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto ini</label>
            </div>
        </div>
        @endif
        <div>
            <label class="form-label">{{ $contactHeroBg ? 'Ganti Background' : 'Upload Background' }}</label>
            <input type="file" name="contact_hero_bg" accept="image/jpeg,image/png,image/webp" class="form-input p-2" id="contactBgInput" onchange="previewContactBg(this)">
            <img id="contactBgPreview" src="#" alt="Preview" class="hidden mt-3 h-32 rounded-xl object-cover border border-gray-200 shadow-sm">
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="btn-primary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            Simpan Semua Perubahan
        </button>
        <a href="{{ route('contact') }}" target="_blank" class="btn-secondary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            Lihat di Website
        </a>
    </div>
</form>

@push('scripts')
<script>
function previewContactBg(input) {
    const prev = document.getElementById('contactBgPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => { prev.src = e.target.result; prev.classList.remove('hidden'); };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
