<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Traits\HasBase64Image;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    // Helper: simpan gambar upload sebagai base64 ke SiteSetting
    private function saveImageSetting(Request $request, string $field, string $group): void
    {
        if ($request->hasFile($field)) {
            $base64 = $this->fileToBase64($request->file($field));
            SiteSetting::set($field, $base64, $group);
        }
        if ($request->boolean('remove_' . $field)) {
            SiteSetting::set($field, null, $group);
        }
    }

    private function fileToBase64(\Illuminate\Http\UploadedFile $file): string
    {
        $mime   = $file->getMimeType();
        $binary = file_get_contents($file->getRealPath());
        return "data:{$mime};base64," . base64_encode($binary);
    }

    // ─── Beranda ─────────────────────────────────────────────────────────────

    public function home()
    {
        $settings = SiteSetting::getGroup('home');
        return view('admin.settings.home', compact('settings'));
    }

    public function updateHome(Request $request)
    {
        $request->validate([
            'home_hero_badge'   => 'nullable|string|max:100',
            'home_hero_title'   => 'nullable|string|max:200',
            'home_hero_accent'  => 'nullable|string|max:100',
            'home_hero_desc'    => 'nullable|string',
            'home_hero_btn1'    => 'nullable|string|max:50',
            'home_hero_btn2'    => 'nullable|string|max:50',
            'home_stat1_number' => 'nullable|string|max:20',
            'home_stat1_label'  => 'nullable|string|max:60',
            'home_stat2_number' => 'nullable|string|max:20',
            'home_stat2_label'  => 'nullable|string|max:60',
            'home_stat3_number' => 'nullable|string|max:20',
            'home_stat3_label'  => 'nullable|string|max:60',
            'home_stat4_number' => 'nullable|string|max:20',
            'home_stat4_label'  => 'nullable|string|max:60',
            'home_about_title'  => 'nullable|string|max:200',
            'home_about_p1'     => 'nullable|string',
            'home_about_p2'     => 'nullable|string',
            'home_cta_title'    => 'nullable|string|max:200',
            'home_cta_desc'     => 'nullable|string',
            'home_cta_btn1'     => 'nullable|string|max:50',
            'home_cta_btn2'     => 'nullable|string|max:50',
            'home_programs_label' => 'nullable|string|max:60',
            'home_programs_title' => 'nullable|string|max:200',
            'home_programs_desc'  => 'nullable|string',
            'home_hero_bg'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'home_about_image'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'site_logo'           => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);

        // Gambar disimpan ke database sebagai base64
        $this->saveImageSetting($request, 'home_hero_bg',     'home');
        $this->saveImageSetting($request, 'home_about_image', 'home');
        $this->saveImageSetting($request, 'site_logo',        'general');

        // Teks
        SiteSetting::saveGroup('home', $request->only([
            'home_hero_badge','home_hero_title','home_hero_accent','home_hero_desc',
            'home_hero_btn1','home_hero_btn2',
            'home_stat1_number','home_stat1_label','home_stat2_number','home_stat2_label',
            'home_stat3_number','home_stat3_label','home_stat4_number','home_stat4_label',
            'home_about_title','home_about_p1','home_about_p2',
            'home_cta_title','home_cta_desc','home_cta_btn1','home_cta_btn2',
            'home_programs_label','home_programs_title','home_programs_desc',
        ]));

        return back()->with('success', 'Halaman Beranda berhasil diperbarui.');
    }

    // ─── Tentang ─────────────────────────────────────────────────────────────

    public function about()
    {
        $settings = SiteSetting::getGroup('about');
        return view('admin.settings.about', compact('settings'));
    }

    public function updateAbout(Request $request)
    {
        $request->validate([
            'about_hero_label'  => 'nullable|string|max:60',
            'about_hero_title'  => 'nullable|string|max:200',
            'about_hero_desc'   => 'nullable|string',
            'about_history'     => 'nullable|string',
            'about_founded'     => 'nullable|string|max:20',
            'about_vision'      => 'nullable|string',
            'about_goals'       => 'nullable|string',
            'about_mission'     => 'nullable|string',
            'about_legal_name'  => 'nullable|string|max:200',
            'about_notaris'     => 'nullable|string|max:200',
            'about_kemenkumham' => 'nullable|string|max:200',
            'about_npwp'        => 'nullable|string|max:30',
            'about_rekening'    => 'nullable|string|max:100',
            'about_bank'        => 'nullable|string|max:100',
            'about_pembina'     => 'nullable|string',
            'about_pengawas'    => 'nullable|string',
            'about_pengurus'    => 'nullable|string',
            'about_hero_image'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $this->saveImageSetting($request, 'about_hero_image', 'about');

        SiteSetting::saveGroup('about', $request->only([
            'about_hero_label','about_hero_title','about_hero_desc',
            'about_history','about_founded','about_vision','about_goals','about_mission',
            'about_legal_name','about_notaris','about_kemenkumham','about_npwp',
            'about_rekening','about_bank','about_pembina','about_pengawas','about_pengurus',
        ]));

        return back()->with('success', 'Halaman Tentang berhasil diperbarui.');
    }

    // ─── Kontak ───────────────────────────────────────────────────────────────

    public function contact()
    {
        $settings = SiteSetting::getGroup('contact');
        return view('admin.settings.contact', compact('settings'));
    }

    public function updateContact(Request $request)
    {
        $request->validate([
            'contact_phone'       => 'nullable|string|max:30',
            'contact_whatsapp'    => 'nullable|string|max:30',
            'contact_email'       => 'nullable|email|max:100',
            'contact_email2'      => 'nullable|email|max:100',
            'contact_website'     => 'nullable|string|max:100',
            'contact_address'     => 'nullable|string',
            'contact_maps_url'    => 'nullable|url|max:500',
            'contact_instagram'   => 'nullable|string|max:100',
            'contact_facebook'    => 'nullable|string|max:100',
            'contact_rekening'    => 'nullable|string|max:50',
            'contact_bank'        => 'nullable|string|max:100',
            'contact_atas_nama'   => 'nullable|string|max:100',
            'contact_hero_label'  => 'nullable|string|max:60',
            'contact_hero_title'  => 'nullable|string|max:200',
            'contact_hero_desc'   => 'nullable|string',
            'contact_hero_bg'     => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $this->saveImageSetting($request, 'contact_hero_bg', 'contact');

        SiteSetting::saveGroup('contact', $request->only([
            'contact_phone','contact_whatsapp','contact_email','contact_email2',
            'contact_website','contact_address','contact_maps_url',
            'contact_instagram','contact_facebook',
            'contact_rekening','contact_bank','contact_atas_nama',
            'contact_hero_label','contact_hero_title','contact_hero_desc',
        ]));

        return back()->with('success', 'Info kontak berhasil diperbarui.');
    }

    // ─── Program ─────────────────────────────────────────────────────────────

    public function programs()
    {
        $settings = SiteSetting::getGroup('programs');
        return view('admin.settings.programs', compact('settings'));
    }

    public function updatePrograms(Request $request)
    {
        $request->validate([
            'programs_hero_label' => 'nullable|string|max:60',
            'programs_hero_title' => 'nullable|string|max:200',
            'programs_hero_desc'  => 'nullable|string',
            'programs_hero_bg' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $this->saveImageSetting($request, 'programs_hero_bg', 'programs');

        SiteSetting::saveGroup('programs', $request->only([
            'programs_hero_label','programs_hero_title','programs_hero_desc',
        ]));

        return back()->with('success', 'Background halaman Program berhasil diperbarui.');
    }

    // ─── Kegiatan ─────────────────────────────────────────────────────────────

    public function activities()
    {
        $settings = SiteSetting::getGroup('activities');
        return view('admin.settings.activities', compact('settings'));
    }

    public function updateActivities(Request $request)
    {
        $request->validate([
            'activities_hero_label' => 'nullable|string|max:60',
            'activities_hero_title' => 'nullable|string|max:200',
            'activities_hero_desc'  => 'nullable|string',
            'activities_hero_bg' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $this->saveImageSetting($request, 'activities_hero_bg', 'activities');

        SiteSetting::saveGroup('activities', $request->only([
            'activities_hero_label','activities_hero_title','activities_hero_desc',
        ]));

        return back()->with('success', 'Background halaman Kegiatan berhasil diperbarui.');
    }

    // ─── Mitra Kami ───────────────────────────────────────────────────────────

    public function partners()
    {
        $settings = SiteSetting::getGroup('partners');
        return view('admin.settings.partners', compact('settings'));
    }

    public function updatePartners(Request $request)
    {
        $request->validate([
            'partners_hero_title'    => 'nullable|string|max:200',
            'partners_hero_desc'     => 'nullable|string',
            'partners_section_title' => 'nullable|string|max:200',
            'partners_section_desc'  => 'nullable|string',
            'partners_cta_title'     => 'nullable|string|max:200',
            'partners_cta_desc'      => 'nullable|string',
            'partners_hero_bg'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ]);

        $this->saveImageSetting($request, 'partners_hero_bg', 'partners');

        SiteSetting::saveGroup('partners', $request->only([
            'partners_hero_title',
            'partners_section_title',
            'partners_section_desc',
            'partners_cta_title',
            'partners_cta_desc',
            'partners_hero_desc',
        ]));

        return back()->with('success', 'Halaman Mitra Kami berhasil diperbarui.');
    }
}
