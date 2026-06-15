@extends('layouts.app')
@section('title', 'Hubungi Kami')
@php use Illuminate\Support\Facades\Storage; @endphp

@section('content')

<section class="hero-section pt-48 pb-32 bg-gradient-to-br from-neutral-900 via-primary-dark to-primary-800 relative overflow-hidden"
    @if(!empty($s['contact_hero_bg']))
    style="background: linear-gradient(rgba(15,32,39,0.85), rgba(15,118,110,0.78)), url('{{ $s['contact_hero_bg'] }}') center/cover no-repeat; background-attachment:scroll; background-size:cover !important; background-position:center center !important;"
    @endif>
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-label" style="color:#5eead4">{{ $s['contact_hero_label'] ?? 'Hubungi Kami' }}</div>
        <h1 class="font-serif text-5xl lg:text-6xl text-white leading-tight mt-2 max-w-3xl">{{ $s['contact_hero_title'] ?? 'Mari Berkolaborasi untuk Perubahan' }}</h1>
        @if(!empty($s['contact_hero_desc']))
        <p class="mt-4 text-white/80 text-lg max-w-2xl leading-relaxed">{{ $s['contact_hero_desc'] }}</p>
        @endif
        <p class="text-white/60 text-lg mt-6 max-w-xl">Kami terbuka untuk kemitraan, kolaborasi, kerelawanan, dan berbagai bentuk dukungan lainnya.</p>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-5 gap-12">

            {{-- Info --}}
            <div class="lg:col-span-2 space-y-5">
                <div>
                    <div class="section-label">Info Kontak</div>
                    <h2 class="font-serif text-3xl text-neutral-900 mt-1">Temukan Kami</h2>
                </div>

                @if(!empty($s['contact_address']))
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex gap-4">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-neutral-400 font-medium mb-1">Alamat Kantor</p>
                        <p class="text-sm font-medium text-neutral-700 whitespace-pre-line">{{ $s['contact_address'] }}</p>
                    </div>
                </div>
                @endif

                @if(!empty($s['contact_phone']))
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex gap-4">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-neutral-400 font-medium mb-1">Telepon / WhatsApp</p>
                        <a href="https://wa.me/{{ $s['contact_whatsapp'] ?? '' }}" target="_blank" class="text-sm font-medium text-primary hover:underline">{{ $s['contact_phone'] }}</a>
                    </div>
                </div>
                @endif

                @if(!empty($s['contact_email']))
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex gap-4">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-neutral-400 font-medium mb-1">Email</p>
                        <a href="mailto:{{ $s['contact_email'] }}" class="text-sm font-medium text-primary hover:underline block">{{ $s['contact_email'] }}</a>
                        @if(!empty($s['contact_email2']))
                        <a href="mailto:{{ $s['contact_email2'] }}" class="text-sm font-medium text-primary hover:underline block">{{ $s['contact_email2'] }}</a>
                        @endif
                    </div>
                </div>
                @endif

                @if(!empty($s['contact_website']))
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm flex gap-4">
                    <div class="w-10 h-10 bg-primary-50 rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <div>
                        <p class="text-xs text-neutral-400 font-medium mb-1">Website</p>
                        <a href="https://{{ ltrim($s['contact_website'],'https://') }}" target="_blank" class="text-sm font-medium text-primary hover:underline">{{ $s['contact_website'] }}</a>
                    </div>
                </div>
                @endif

                {{-- Sosmed --}}
                @if(!empty($s['contact_instagram']) || !empty($s['contact_facebook']))
                <div class="bg-white rounded-2xl p-5 border border-neutral-100 shadow-sm">
                    <p class="text-xs text-neutral-400 font-medium mb-3">Media Sosial</p>
                    <div class="flex gap-3 flex-wrap">
                        @if(!empty($s['contact_instagram']))
                        <a href="https://instagram.com/{{ $s['contact_instagram'] }}" target="_blank"
                           class="flex items-center gap-2 px-4 py-2 rounded-lg bg-neutral-50 border border-neutral-200 hover:border-primary hover:text-primary transition-colors text-sm font-medium text-neutral-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                            @{{ $s['contact_instagram'] }}
                        </a>
                        @endif
                        @if(!empty($s['contact_facebook']))
                        <a href="https://facebook.com/{{ $s['contact_facebook'] }}" target="_blank"
                           class="flex items-center gap-2 px-4 py-2 rounded-lg bg-neutral-50 border border-neutral-200 hover:border-primary hover:text-primary transition-colors text-sm font-medium text-neutral-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                            {{ $s['contact_facebook'] }}
                        </a>
                        @endif
                    </div>
                </div>
                @endif

                @if(!empty($s['contact_rekening']))
                <div class="bg-primary-50 rounded-2xl p-5 border border-primary-100">
                    <p class="text-xs text-primary font-semibold uppercase tracking-wide mb-2">Rekening Donasi</p>
                    <p class="font-bold text-neutral-900 text-lg tracking-wider">{{ $s['contact_rekening'] }}</p>
                    <p class="text-sm text-neutral-500 mt-1">a.n. {{ $s['contact_atas_nama'] ?? 'Yayasan Muara Hati' }}</p>
                    <p class="text-sm text-neutral-500">{{ $s['contact_bank'] ?? '' }}</p>
                </div>
                @endif
            </div>

            {{-- Form --}}
            <div class="lg:col-span-3">
                <div class="bg-white rounded-3xl p-8 border border-neutral-100 shadow-sm">
                    <h2 class="font-serif text-3xl text-neutral-900 mb-2">Kirim Pesan</h2>
                    <p class="text-neutral-500 text-sm mb-8">Isi formulir di bawah dan tim kami akan merespons dalam 1–2 hari kerja.</p>

                    @if(session('success'))
                    <div class="mb-6 p-4 bg-green-50 border border-green-200 rounded-xl flex items-center gap-3">
                        <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p class="text-green-700 text-sm font-medium">{{ session('success') }}</p>
                    </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                        @csrf
                        <div class="grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-neutral-700 mb-1.5">Nama Lengkap <span class="text-red-400">*</span></label>
                                <input type="text" name="nama" value="{{ old('nama') }}" class="form-input @error('nama') border-red-400 @enderror" placeholder="Nama Anda" required>
                                @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-neutral-700 mb-1.5">Email <span class="text-red-400">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-input @error('email') border-red-400 @enderror" placeholder="email@contoh.com" required>
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 mb-1.5">Subjek <span class="text-red-400">*</span></label>
                            <input type="text" name="subjek" value="{{ old('subjek') }}" class="form-input @error('subjek') border-red-400 @enderror" placeholder="Topik pesan Anda" required>
                            @error('subjek')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 mb-1.5">Jenis Kolaborasi</label>
                            <select name="jenis" class="form-input">
                                <option value="">Pilih jenis...</option>
                                @foreach(['kemitraan'=>'Kemitraan / MoU','relawan'=>'Menjadi Relawan','donasi'=>'Donasi / Sponsor','layanan'=>'Pertanyaan Layanan','riset'=>'Riset / Akademik','lainnya'=>'Lainnya'] as $val => $lbl)
                                <option value="{{ $val }}" {{ old('jenis') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-neutral-700 mb-1.5">Pesan <span class="text-red-400">*</span></label>
                            <textarea name="pesan" rows="5" class="form-input resize-none @error('pesan') border-red-400 @enderror" placeholder="Tuliskan pesan atau pertanyaan Anda..." required>{{ old('pesan') }}</textarea>
                            @error('pesan')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="w-full py-4 bg-primary text-white rounded-xl font-semibold hover:bg-primary-dark transition-all hover:scale-[1.01] shadow-lg shadow-primary/30 flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@if(!empty($s['contact_maps_url']))
<section class="h-64 bg-neutral-200 relative overflow-hidden">
    <div class="absolute inset-0 flex items-center justify-center flex-col gap-3 text-neutral-400">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
        <p class="text-sm font-medium">{{ $s['contact_address'] ?? '' }}</p>
        <a href="{{ $s['contact_maps_url'] }}" target="_blank" class="text-xs text-primary hover:underline font-semibold">Buka di Google Maps →</a>
    </div>
</section>
@endif
@endsection
