<?php
namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\ContactMessage;
use App\Models\Partner;
use App\Models\Program;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $s = SiteSetting::getGroup('home');

        // Statistik: ambil dari settings, fallback ke default
        $stats = [
            ['number' => $s['home_stat1_number'] ?? '20+', 'label' => $s['home_stat1_label'] ?? 'Tahun Berdiri'],
            ['number' => $s['home_stat2_number'] ?? (Program::active()->count() ?: '5'), 'label' => $s['home_stat2_label'] ?? 'Program Utama'],
            ['number' => $s['home_stat3_number'] ?? '3',   'label' => $s['home_stat3_label'] ?? 'MoU Pengadilan'],
            ['number' => $s['home_stat4_number'] ?? '4',   'label' => $s['home_stat4_label'] ?? 'Kecamatan Dampingan'],
        ];

        // Ambil semua program aktif untuk ditampilkan di beranda
        $programs = Program::active()->get();

        return view('home', compact('stats', 'programs', 's'));
    }

    public function about()
    {
        $s = SiteSetting::getGroup('about');

        $parseOrg = function (string $raw): array {
            return collect(explode("\n", trim($raw)))
                ->filter()
                ->map(fn($line) => array_combine(
                    ['nama', 'jabatan'],
                    array_pad(explode('|', $line, 2), 2, '')
                ))
                ->values()
                ->toArray();
        };

        $structure = [
            'pembina'  => $parseOrg($s['about_pembina']  ?? ''),
            'pengawas' => $parseOrg($s['about_pengawas'] ?? ''),
            'pengurus' => $parseOrg($s['about_pengurus'] ?? ''),
        ];

        $misi = collect(explode("\n", $s['about_mission'] ?? ''))
            ->map('trim')->filter()->values()->toArray();

        $legalitas = [
            ['tahun'=>'2003','judul'=>'Pendirian BILiC',          'desc'=>'BILiC berdiri pada '.($s['about_founded']??'23 Agustus 2003').', berawal dari keresahan kelompok disabilitas terhadap minimnya aksesibilitas.'],
            ['tahun'=>'2005','judul'=>'Izin Operasional Pertama', 'desc'=>'Mendapat izin operasional dari notaris Bandung No. 12 pada 14 April 2005 atas nama Yayasan Hidup Independent.'],
            ['tahun'=>'2013','judul'=>'Yayasan Muara Hati',       'desc'=>'Berganti nama menjadi '.($s['about_legal_name']??'Yayasan Muara Hati').'. Akta Notaris No. 10, Pengesahan Kemenkumham: AHU–643.AH.01.04 Tahun 2013.'],
            ['tahun'=>'2024','judul'=>'Pembaruan Kepengurusan',   'desc'=>'Akta Notaris No. 12, Pengesahan Kemenkumham: '.($s['about_kemenkumham']??'AHU–0004488.AH.01.12 Tahun 2024').'. NPWP: '.($s['about_npwp']??'31.821.931.8.424.000').'.'],
        ];

        return view('about', compact('structure', 'legalitas', 's', 'misi'));
    }

    public function programs()
    {
        $programs = Program::active()->get();
        $s = SiteSetting::getGroup('programs');
        return view('programs', compact('programs', 's'));
    }

    public function activities()
    {
        $activities = Activity::active()->get();
        $s = SiteSetting::getGroup('activities');
        return view('activities', compact('activities', 's'));
    }

    public function activityDetail(string $slug)
    {
        // Cari by slug dulu, fallback ke id untuk data lama yang belum punya slug
        $activity = Activity::where('slug', $slug)->where('is_active', true)->first();

        if (!$activity) {
            // Fallback: jika slug belum ada, auto-generate lalu redirect
            $activity = Activity::where('is_active', true)->get()->first(function($a) use ($slug) {
                return \Illuminate\Support\Str::slug($a->title) === $slug;
            });
            if (!$activity) abort(404);
        }

        // Kegiatan terkait di tahun yang sama
        $related = Activity::active()
            ->where('id', '!=', $activity->id)
            ->where('year', $activity->year)
            ->limit(3)
            ->get();

        if ($related->count() < 3) {
            $more = Activity::active()
                ->where('id', '!=', $activity->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->limit(3 - $related->count())
                ->get();
            $related = $related->merge($more);
        }

        $s = SiteSetting::getGroup('activities');
        return view('activity-detail', compact('activity', 'related', 's'));
    }

    public function partners()
    {
        $partners = Partner::active()->get();
        $s = SiteSetting::getGroup('partners');
        return view('partners', compact('partners', 's'));
    }

    public function contact()
    {
        $s = SiteSetting::getGroup('contact');
        return view('contact', compact('s'));
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'nama'   => 'required|string|max:100',
            'email'  => 'required|email',
            'subjek' => 'required|string|max:150',
            'pesan'  => 'required|string|max:2000',
        ]);

        ContactMessage::create([
            'nama'   => $request->nama,
            'email'  => $request->email,
            'subjek' => $request->subjek,
            'jenis'  => $request->jenis,
            'pesan'  => $request->pesan,
        ]);

        return back()->with('success', 'Pesan Anda telah terkirim! Kami akan menghubungi Anda segera.');
    }
}
