@extends('admin.layouts.app')
@section('title', 'Edit Beranda')
@section('page-title', 'Edit Halaman Beranda')
@section('page-subtitle', 'Ubah teks, foto, dan semua konten halaman utama website')

@section('content')

<form action="{{ route('admin.settings.home.update') }}" method="POST"
      enctype="multipart/form-data" class="space-y-6 max-w-5xl">
    @csrf

    {{-- ===== LOGO WEBSITE ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                </svg>
            </div>
            Logo Website
        </h3>
        <p class="text-xs text-gray-400">Logo ini tampil di navbar, footer, sidebar admin, dan halaman login. Format PNG dengan background transparan sangat disarankan.</p>

        @php $siteLogo = $settings['site_logo'] ?? null; @endphp
        @if($siteLogo)
        <div class="flex items-center gap-6">
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <img src="{{ $siteLogo }}" alt="Logo" class="h-16 w-auto object-contain">
            </div>
            <div class="bg-neutral-900 border border-gray-700 rounded-xl p-4 shadow-sm">
                <img src="{{ $siteLogo }}" alt="Logo dark" class="h-16 w-auto object-contain brightness-0 invert">
            </div>
            <div class="text-xs text-gray-400 space-y-1">
                <p>Kiri: tampilan di latar terang (navbar)</p>
                <p>Kanan: tampilan di latar gelap (footer/admin)</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="remove_site_logo" value="1" id="del_logo" class="rounded">
            <label for="del_logo" class="text-xs text-red-500 font-medium cursor-pointer">Hapus logo ini</label>
        </div>
        @else
        <div class="flex items-center gap-4">
            <div class="h-20 w-48 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400 text-sm border border-dashed border-gray-300">
                Belum ada logo
            </div>
        </div>
        @endif
        <div>
            <label class="form-label">{{ $siteLogo ? 'Ganti Logo' : 'Upload Logo' }}</label>
            <input type="file" name="site_logo" accept="image/*" class="form-input p-2"
                   onchange="previewLogo(this)">
            <img id="logoPreview" src="#" alt="Preview" class="hidden mt-3 h-16 rounded-xl object-contain border border-gray-200 shadow-sm bg-white p-2">
        </div>
    </div>

    {{-- ===== BACKGROUND HERO ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-purple-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            Foto Background Hero (Banner Utama)
        </h3>
        <p class="text-xs text-gray-400">Foto ini akan menjadi latar belakang bagian hero di halaman utama. Kosongkan untuk menggunakan warna gradien default. Ukuran ideal: 1920×1080px.</p>

        @php $heroBg = $settings['home_hero_bg'] ?? null; @endphp
        @if($heroBg)
        <div class="relative inline-block">
            <img src="{{ $heroBg }}" alt="Background Hero" class="h-40 rounded-xl object-cover border border-gray-200 shadow-sm">
            <div class="mt-2 flex items-center gap-2">
                <input type="checkbox" name="remove_home_hero_bg" value="1" id="del_hero_bg" class="rounded">
                <label for="del_hero_bg" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto background ini</label>
            </div>
        </div>
        @else
        <div class="h-28 bg-gradient-to-r from-slate-800 to-teal-700 rounded-xl flex items-center justify-center text-white/40 text-sm">
            Gradien default (belum ada foto)
        </div>
        @endif
        <div>
            <label class="form-label">{{ $heroBg ? 'Ganti Foto Background' : 'Upload Foto Background' }}</label>
            <input type="file" name="home_hero_bg" accept="image/*" class="form-input p-2">
        </div>
    </div>

    {{-- ===== TEKS HERO ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-primary-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
            </div>
            Teks Hero (Banner Utama)
        </h3>

        <div>
            <label class="form-label">Label Badge (teks kecil di atas judul)</label>
            <input type="text" name="home_hero_badge"
                   value="{{ old('home_hero_badge', $settings['home_hero_badge'] ?? 'Berdiri sejak 23 Agustus 2003') }}"
                   class="form-input" placeholder="Berdiri sejak 23 Agustus 2003">
        </div>
        <div>
            <label class="form-label">Judul Hero</label>
            <input type="text" name="home_hero_title"
                   value="{{ old('home_hero_title', $settings['home_hero_title'] ?? 'Bergerak untuk Indonesia yang Inklusif') }}"
                   class="form-input" placeholder="Bergerak untuk Indonesia yang Inklusif">
        </div>
        <div>
            <label class="form-label">Kata Aksen (kata yang dicetak miring & berwarna di judul)</label>
            <input type="text" name="home_hero_accent"
                   value="{{ old('home_hero_accent', $settings['home_hero_accent'] ?? 'Indonesia') }}"
                   class="form-input" placeholder="Indonesia">
            <p class="text-xs text-gray-400 mt-1">Ketik kata yang ada di judul di atas yang ingin diberi warna berbeda.</p>
        </div>
        <div>
            <label class="form-label">Deskripsi / Paragraf Hero</label>
            <textarea name="home_hero_desc" rows="3" class="form-textarea"
                      placeholder="BILiC adalah organisasi disabilitas...">{{ old('home_hero_desc', $settings['home_hero_desc'] ?? '') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Teks Tombol Utama (hijau)</label>
                <input type="text" name="home_hero_btn1"
                       value="{{ old('home_hero_btn1', $settings['home_hero_btn1'] ?? 'Lihat Program') }}"
                       class="form-input" placeholder="Lihat Program">
            </div>
            <div>
                <label class="form-label">Teks Tombol Sekunder (outline)</label>
                <input type="text" name="home_hero_btn2"
                       value="{{ old('home_hero_btn2', $settings['home_hero_btn2'] ?? 'Jadi Mitra') }}"
                       class="form-input" placeholder="Jadi Mitra">
            </div>
        </div>

    </div>

    {{-- ===== STATISTIK ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-amber-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            4 Kotak Statistik / Angka Pencapaian
        </h3>
        <p class="text-xs text-gray-400">Tampil sebagai 4 kotak angka di bawah hero. Contoh angka: "20+", "500+", "5".</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach([1,2,3,4] as $i)
            <div class="bg-gray-50 rounded-xl p-4 space-y-3 border border-gray-100">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Stat {{ $i }}</p>
                <div>
                    <label class="form-label text-xs">Angka</label>
                    <input type="text" name="home_stat{{ $i }}_number"
                           value="{{ old('home_stat'.$i.'_number', $settings['home_stat'.$i.'_number'] ?? '') }}"
                           class="form-input" placeholder="20+">
                </div>
                <div>
                    <label class="form-label text-xs">Label</label>
                    <input type="text" name="home_stat{{ $i }}_label"
                           value="{{ old('home_stat'.$i.'_label', $settings['home_stat'.$i.'_label'] ?? '') }}"
                           class="form-input" placeholder="Tahun Pengalaman">
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- ===== BAGIAN TENTANG DI BERANDA ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            Bagian "Tentang BILiC" di Beranda
        </h3>
        <p class="text-xs text-gray-400">Bagian yang tampil di tengah halaman beranda. Jika upload foto, foto akan menggantikan grid kartu di sebelah kanan.</p>

        <div>
            <label class="form-label">Judul</label>
            <input type="text" name="home_about_title"
                   value="{{ old('home_about_title', $settings['home_about_title'] ?? 'Filosofi Independent Living sebagai Landasan') }}"
                   class="form-input">
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Paragraf 1</label>
                <textarea name="home_about_p1" rows="4" class="form-textarea"
                          placeholder="Berawal dari keresahan...">{{ old('home_about_p1', $settings['home_about_p1'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="form-label">Paragraf 2</label>
                <textarea name="home_about_p2" rows="4" class="form-textarea"
                          placeholder="BILiC berpegang pada...">{{ old('home_about_p2', $settings['home_about_p2'] ?? '') }}</textarea>
            </div>
        </div>

        {{-- Foto tentang di beranda --}}
        @php $aboutImg = $settings['home_about_image'] ?? null; @endphp
        <div class="border-t border-gray-100 pt-5 space-y-3">
            <label class="form-label">Foto Ilustrasi (sebelah kanan teks)</label>
            <p class="text-xs text-gray-400">Jika diisi, foto ini akan menggantikan grid kartu di sebelah kanan. Kosongkan untuk tampilan default.</p>
            @if($aboutImg)
            <div>
                <img src="{{ $aboutImg }}" alt="About Image" class="h-32 rounded-xl object-cover border border-gray-200 shadow-sm">
                <div class="mt-2 flex items-center gap-2">
                    <input type="checkbox" name="remove_home_about_image" value="1" id="del_about_img" class="rounded">
                    <label for="del_about_img" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto ini (kembali ke tampilan kartu)</label>
                </div>
            </div>
            @endif
            <input type="file" name="home_about_image" accept="image/*" class="form-input p-2">
        </div>
    </div>

    {{-- ===== CTA BAWAH ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-green-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
            </div>
            Banner CTA (Ajakan Bergabung) — Bagian Paling Bawah
        </h3>
        <div>
            <label class="form-label">Judul CTA</label>
            <input type="text" name="home_cta_title"
                   value="{{ old('home_cta_title', $settings['home_cta_title'] ?? 'Bersama Wujudkan Indonesia Inklusif') }}"
                   class="form-input">
        </div>
        <div>
            <label class="form-label">Deskripsi CTA</label>
            <textarea name="home_cta_desc" rows="2" class="form-textarea"
                      placeholder="Bergabunglah sebagai mitra, relawan, atau donatur...">{{ old('home_cta_desc', $settings['home_cta_desc'] ?? '') }}</textarea>
        </div>
        <div class="grid sm:grid-cols-2 gap-5">
            <div>
                <label class="form-label">Teks Tombol Utama (putih)</label>
                <input type="text" name="home_cta_btn1"
                       value="{{ old('home_cta_btn1', $settings['home_cta_btn1'] ?? 'Hubungi Kami') }}"
                       class="form-input">
            </div>
            <div>
                <label class="form-label">Teks Tombol Sekunder (outline)</label>
                <input type="text" name="home_cta_btn2"
                       value="{{ old('home_cta_btn2', $settings['home_cta_btn2'] ?? 'Pelajari Lebih') }}"
                       class="form-input">
            </div>
        </div>
    </div>

    {{-- ===== SECTION PROGRAM / LIMA PILAR ===== --}}
    <div class="admin-card p-6 space-y-5">
        <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
            <div class="w-6 h-6 bg-teal-100 rounded-lg flex items-center justify-center">
                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h8"/>
                </svg>
            </div>
            Section "Program Kami" di Beranda
        </h3>
        <p class="text-xs text-gray-400">Teks judul dan deskripsi pada bagian daftar program di halaman beranda.</p>
        <div>
            <label class="form-label">Label Kecil (di atas judul)</label>
            <input type="text" name="home_programs_label"
                   value="{{ old('home_programs_label', $settings['home_programs_label'] ?? 'Program Kami') }}"
                   class="form-input" placeholder="Program Kami">
        </div>
        <div>
            <label class="form-label">Judul Utama</label>
            <input type="text" name="home_programs_title"
                   value="{{ old('home_programs_title', $settings['home_programs_title'] ?? 'Lima Pilar Layanan BILiC') }}"
                   class="form-input" placeholder="Lima Pilar Layanan BILiC">
        </div>
        <div>
            <label class="form-label">Deskripsi / Subjudul</label>
            <textarea name="home_programs_desc" rows="2" class="form-textarea"
                      placeholder="Program-program kami dirancang untuk mendukung...">{{ old('home_programs_desc', $settings['home_programs_desc'] ?? 'Program-program kami dirancang untuk mendukung penyandang disabilitas dari penguatan diri hingga kemandirian ekonomi dan advokasi hak.') }}</textarea>
        </div>
    </div>

    <div class="flex items-center gap-3 pb-8">
        <button type="submit" class="btn-primary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            Simpan Semua Perubahan
        </button>
        <a href="{{ route('home') }}" target="_blank" class="btn-secondary px-6 py-2.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            Lihat di Website
        </a>
    </div>
</form>

@push('scripts')
<script>
function previewLogo(input) {
    var preview = document.getElementById('logoPreview');
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush

@endsection
