@extends('admin.layouts.app')
@section('title', $program->exists ? 'Edit Program' : 'Tambah Program')
@section('page-title', $program->exists ? 'Edit Program' : 'Tambah Program')
@section('page-subtitle', $program->exists ? 'Perbarui informasi program: '.$program->title : 'Tambah program layanan baru')

@section('content')

<div class="max-w-3xl">
    <form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}"
          method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @if($program->exists) @method('PUT') @endif

        {{-- Informasi Dasar --}}
        <div class="admin-card p-6 space-y-5">
            <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3">Informasi Dasar</h3>

            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="form-label">Judul Program <span class="text-red-400">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $program->title) }}"
                           class="form-input" placeholder="Contoh: Peer Support" required>
                </div>
                <div class="sm:col-span-2">
                    <label class="form-label">Tagline / Slogan</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $program->tagline) }}"
                           class="form-input" placeholder="Contoh: Bersama, Kita Lebih Kuat">
                </div>
                <div>
                    <label class="form-label">Ikon <span class="text-red-400">*</span></label>
                    <select name="icon" class="form-input" required>
                        @foreach(['heart-handshake'=>'Hati & Tangan','users'=>'Orang-orang','scale'=>'Timbangan','briefcase'=>'Koper/Kerja','info'=>'Info'] as $val=>$lbl)
                        <option value="{{ $val }}" {{ old('icon', $program->icon) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Warna Tema <span class="text-red-400">*</span></label>
                    <div class="flex gap-2 items-center">
                        <input type="color" name="color" value="{{ old('color', $program->color ?? '#0d9488') }}"
                               class="w-12 h-10 rounded-xl border border-gray-200 cursor-pointer p-1" id="colorPicker">
                        <input type="text" id="colorHex" value="{{ old('color', $program->color ?? '#0d9488') }}"
                               class="form-input" placeholder="#0d9488">
                    </div>
                    <div class="flex gap-2 mt-2 flex-wrap">
                        @foreach(['#0d9488','#d97706','#16a34a','#2563eb','#7c3aed','#dc2626','#0891b2','#9333ea'] as $c)
                        <button type="button" onclick="setColor('{{ $c }}')"
                                class="w-6 h-6 rounded-full border-2 border-white shadow-md hover:scale-110 transition-transform"
                                style="background:{{ $c }}"></button>
                        @endforeach
                    </div>
                </div>
                <div>
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="order" value="{{ old('order', $program->order ?? 0) }}"
                           class="form-input" min="0" max="99">
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="is_active" class="form-input">
                        <option value="1" {{ old('is_active', $program->is_active ?? 1) ? 'selected' : '' }}>Aktif (tampil di website & beranda)</option>
                        <option value="0" {{ !old('is_active', $program->is_active ?? 1) ? 'selected' : '' }}>Nonaktif (sembunyikan)</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Foto Program --}}
        <div class="admin-card p-6 space-y-4">
            <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3 flex items-center gap-2">
                <div class="w-6 h-6 bg-pink-100 rounded-lg flex items-center justify-center">
                    <svg class="w-3.5 h-3.5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                Foto Program
            </h3>
            <p class="text-xs text-gray-400">Foto ini akan tampil di kartu program — baik di halaman beranda maupun halaman Program. Ukuran ideal: 800×450px (landscape).</p>

            @if($program->image)
            <div class="space-y-2">
                <img src="{{ $program->image_url }}" alt="{{ $program->title }}"
                     class="h-40 rounded-xl object-cover border border-gray-200 shadow-sm">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="remove_image" value="1" id="del_img" class="rounded">
                    <label for="del_img" class="text-xs text-red-500 font-medium cursor-pointer">Hapus foto ini</label>
                </div>
            </div>
            @endif

            <div>
                <label class="form-label">{{ $program->image ? 'Ganti Foto' : 'Upload Foto' }}</label>
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-input p-2"
                       id="imgInput" onchange="previewImg(this)">
                <img id="imgPreview" src="#" alt="Preview" class="hidden mt-3 h-36 rounded-xl object-cover border border-gray-200 shadow-sm">
            </div>
        </div>

        {{-- Deskripsi & Manfaat --}}
        <div class="admin-card p-6 space-y-5">
            <h3 class="font-semibold text-gray-900 border-b border-gray-100 pb-3">Deskripsi & Manfaat</h3>
            <div>
                <label class="form-label">Deskripsi Lengkap <span class="text-red-400">*</span></label>
                <textarea name="description" rows="5" class="form-textarea" required
                          placeholder="Jelaskan program ini secara lengkap...">{{ old('description', $program->description) }}</textarea>
            </div>
            <div>
                <label class="form-label">Daftar Manfaat / Layanan</label>
                <p class="text-xs text-gray-400 mb-2">Satu manfaat per baris. Setiap baris menjadi satu poin daftar.</p>
                <textarea name="benefits_raw" rows="6" class="form-textarea font-mono text-xs"
                          placeholder="Meningkatkan kepercayaan diri&#10;Memberikan motivasi hidup&#10;Mengurangi rasa terisolasi">{{ old('benefits_raw', implode("\n", $program->benefits_list)) }}</textarea>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="btn-primary px-6 py-2.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                {{ $program->exists ? 'Simpan Perubahan' : 'Tambah Program' }}
            </button>
            <a href="{{ route('admin.programs.index') }}" class="btn-secondary px-6 py-2.5">Batal</a>
            @if($program->exists)
            <a href="{{ route('home') }}#{{ $program->slug }}" target="_blank" class="btn-secondary px-6 py-2.5 ml-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                Lihat di Website
            </a>
            @endif
        </div>
    </form>
</div>

@push('scripts')
<script>
function setColor(hex) {
    document.querySelector('[name=color]').value = hex;
    document.getElementById('colorPicker').value = hex;
    document.getElementById('colorHex').value = hex;
}
document.getElementById('colorPicker').addEventListener('input', function() {
    document.getElementById('colorHex').value = this.value;
    document.querySelector('[name=color]').value = this.value;
});
document.getElementById('colorHex').addEventListener('input', function() {
    if (/^#[0-9A-Fa-f]{6}$/.test(this.value)) {
        document.querySelector('[name=color]').value = this.value;
        document.getElementById('colorPicker').value = this.value;
    }
});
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
