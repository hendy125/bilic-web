@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')

<section class="hero-section pt-48 pb-32 bg-gradient-to-br from-neutral-900 via-primary-dark to-primary-800 relative overflow-hidden"
    @if(!empty($s['about_hero_image']))
    style="background: linear-gradient(rgba(15,32,39,0.85), rgba(15,118,110,0.78)), url('{{ $s['about_hero_image'] }}') center/cover no-repeat; background-attachment:scroll; background-size:cover !important; background-position:center center !important;"
    @endif>
    <div class="absolute inset-0 pattern-grid opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="section-label" style="color:#5eead4">{{ $s['about_hero_label'] ?? 'Tentang BILiC' }}</div>
        <h1 class="font-serif text-5xl lg:text-6xl text-white leading-tight mt-2 max-w-3xl">{{ $s['about_hero_title'] ?? 'Dua Dekade Perjuangan untuk Kesetaraan' }}</h1>
        @if(!empty($s['about_hero_desc']))
        <p class="mt-4 text-white/80 text-lg max-w-2xl leading-relaxed">{{ $s['about_hero_desc'] }}</p>
        @else
        <p class="mt-4 text-white/80 text-lg max-w-2xl leading-relaxed">Sejak 23 Agustus 2003, BILiC hadir sebagai garda terdepan dalam memperjuangkan hak, kemandirian, dan martabat penyandang disabilitas di Indonesia.</p>
        @endif
        <p class="text-white/60 text-lg mt-6 max-w-2xl">Sejak {{ $s['about_founded'] ?? '2003' }}, BILiC hadir sebagai garda terdepan dalam memperjuangkan hak, kemandirian, dan martabat penyandang disabilitas di Indonesia.</p>
    </div>
    <div class="wave-bottom"><svg viewBox="0 0 1440 60" xmlns="http://www.w3.org/2000/svg"><path fill="#fafaf9" d="M0,30 C360,60 1080,0 1440,30 L1440,60 L0,60 Z"/></svg></div>
</section>

{{-- History --}}
<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
            <div class="fade-up">
                <div class="section-label">Sejarah</div>
                <h2 class="font-serif text-4xl text-neutral-900 mb-6">Lahir dari Keresahan, Tumbuh dengan Tekad</h2>
                <div class="space-y-4 text-neutral-600 leading-relaxed">
                    @foreach(array_filter(explode("\n\n", $s['about_history'] ?? '')) as $para)
                        <p>{{ trim($para) }}</p>
                    @endforeach
                    @if(empty($s['about_history']))
                        <p>Berawal dari keresahan kelompok disabilitas dan para mahasiswa yang melihat minimnya aksesibilitas di kota Bandung, BILiC resmi berdiri pada <strong class="text-primary">{{ $s['about_founded'] ?? '23 Agustus 2003' }}</strong>.</p>
                    @endif
                </div>
            </div>
            <div class="fade-up space-y-8 pl-4">
                @foreach($legalitas as $item)
                <div class="timeline-item">
                    <div class="bg-white rounded-xl p-5 shadow-sm border border-neutral-100">
                        <span class="badge bg-primary-50 text-primary mb-2">{{ $item['tahun'] }}</span>
                        <h3 class="font-semibold text-neutral-900 mb-1">{{ $item['judul'] }}</h3>
                        <p class="text-sm text-neutral-500 leading-relaxed">{{ $item['desc'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Vision & Mission --}}
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="section-label justify-center">Arah & Tujuan</div>
            <h2 class="font-serif text-4xl text-neutral-900">Visi dan Misi BILiC</h2>
        </div>
        <div class="grid lg:grid-cols-2 gap-8 mb-12">
            <div class="fade-up bg-gradient-to-br from-primary-dark to-primary rounded-3xl p-10 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-12 translate-x-12"></div>
                <p class="text-xs uppercase tracking-widest text-white/50 font-semibold mb-3">Visi</p>
                <p class="font-serif text-2xl italic leading-relaxed">"{{ $s['about_vision'] ?? 'Masyarakat Indonesia yang Inklusif, Sejahtera dalam kesetaraan dan berkeadilan' }}"</p>
            </div>
            <div class="fade-up bg-accent rounded-3xl p-10 text-white relative overflow-hidden">
                <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-12 translate-x-12"></div>
                <p class="text-xs uppercase tracking-widest text-white/60 font-semibold mb-3">Tujuan Umum (Goals)</p>
                <p class="font-serif text-xl leading-relaxed">{{ $s['about_goals'] ?? '' }}</p>
            </div>
        </div>
        <div class="fade-up bg-neutral-50 rounded-3xl p-10 border border-neutral-100">
            <p class="text-xs uppercase tracking-widest text-primary font-semibold mb-6">Misi</p>
            <p class="font-semibold text-neutral-800 mb-6">Meningkatkan kualitas hidup para penyandang disabilitas dengan:</p>
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($misi as $m)
                <div class="flex gap-3">
                    <div class="w-6 h-6 bg-primary-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                        <svg class="w-3.5 h-3.5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-neutral-600 text-sm leading-relaxed">{{ $m }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Structure --}}
<section class="py-20 bg-neutral-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <div class="section-label justify-center">Kepengurusan</div>
            <h2 class="font-serif text-4xl text-neutral-900">Struktur Organisasi</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @php
                $roles = [
                    'pembina'  => ['label' => 'Pembina',         'color' => 'bg-primary'],
                    'pengawas' => ['label' => 'Pengawas',        'color' => 'bg-green-600'],
                    'pengurus' => ['label' => 'Pengurus Harian', 'color' => 'bg-accent'],
                ];
            @endphp
            @foreach($structure as $key => $members)
            @if(!empty($members))
            <div class="fade-up">
                <div class="flex items-center gap-2 mb-5">
                    <div class="w-3 h-3 rounded-full {{ $roles[$key]['color'] }}"></div>
                    <h3 class="font-semibold text-neutral-700 text-sm uppercase tracking-wider">{{ $roles[$key]['label'] }}</h3>
                </div>
                <div class="space-y-3">
                    @foreach($members as $member)
                    <div class="bg-white rounded-xl px-5 py-4 border border-neutral-100 shadow-sm flex items-center gap-3">
                        <div class="w-9 h-9 {{ $roles[$key]['color'] }} rounded-full flex items-center justify-center flex-shrink-0">
                            <span class="text-white font-bold text-sm">{{ strtoupper(substr($member['nama'], 0, 1)) }}</span>
                        </div>
                        <div>
                            <p class="font-semibold text-neutral-900 text-sm">{{ $member['nama'] }}</p>
                            <p class="text-xs text-neutral-400">{{ $member['jabatan'] }}</p>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>
</section>

{{-- Legal Info --}}
<section class="py-16 bg-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-neutral-900 rounded-3xl p-10 text-white">
            <h3 class="font-serif text-2xl mb-8 text-center">Informasi Legalitas</h3>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 text-sm">
                @foreach([
                    ['label' => 'Nama Yayasan',          'val' => $s['about_legal_name']  ?? 'Yayasan Muara Hati'],
                    ['label' => 'Notaris',                'val' => $s['about_notaris']     ?? ''],
                    ['label' => 'Pengesahan Kemenkumham', 'val' => $s['about_kemenkumham'] ?? ''],
                    ['label' => 'NPWP',                   'val' => $s['about_npwp']        ?? ''],
                    ['label' => 'Rekening',               'val' => ($s['about_rekening'] ?? '') . "\n" . ($s['about_bank'] ?? '')],
                    ['label' => 'Didirikan',              'val' => $s['about_founded']     ?? '23 Agustus 2003'],
                ] as $info)
                <div>
                    <p class="text-neutral-500 text-xs uppercase tracking-wider mb-1">{{ $info['label'] }}</p>
                    <p class="text-white font-medium leading-relaxed whitespace-pre-line">{{ $info['val'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@endsection
