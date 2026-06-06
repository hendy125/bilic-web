<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\SettingController;

// ─── Public Routes ────────────────────────────────────────────────────────────
Route::get('/',         [PageController::class, 'home'])->name('home');
Route::get('/tentang',  [PageController::class, 'about'])->name('about');
Route::get('/program',  [PageController::class, 'programs'])->name('programs');
Route::get('/kegiatan', [PageController::class, 'activities'])->name('activities');
Route::get('/kegiatan/{slug}', [PageController::class, 'activityDetail'])->name('activities.show');
Route::get('/mitra',    [PageController::class, 'partners'])->name('partners');
Route::get('/kontak',   [PageController::class, 'contact'])->name('contact');
Route::post('/kontak',  [PageController::class, 'sendContact'])->name('contact.send');

// ─── Admin Routes ─────────────────────────────────────────────────────────────
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('login',   [AuthController::class, 'showLogin'])->name('login');
    Route::post('login',  [AuthController::class, 'login'])->name('login.post');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {

        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Program (dengan upload foto)
        Route::resource('programs', ProgramController::class)->except(['show']);
        Route::post('programs/order', [ProgramController::class, 'updateOrder'])->name('programs.order');

        // Kegiatan (dengan upload foto)
        Route::resource('activities', ActivityController::class)->except(['show']);

        // Mitra Kami
        Route::resource('partners', PartnerController::class)->except(['show']);
        Route::post('partners/order', [PartnerController::class, 'updateOrder'])->name('partners.order');

        // Pesan Masuk
        Route::get('pesan',                   [MessageController::class, 'index'])->name('messages.index');
        Route::get('pesan/{message}',         [MessageController::class, 'show'])->name('messages.show');
        Route::post('pesan/{message}/notes',  [MessageController::class, 'saveNotes'])->name('messages.notes');
        Route::post('pesan/{message}/read',   [MessageController::class, 'markRead'])->name('messages.read');
        Route::post('pesan/{message}/unread', [MessageController::class, 'markUnread'])->name('messages.unread');
        Route::delete('pesan/{message}',      [MessageController::class, 'destroy'])->name('messages.destroy');
        Route::post('pesan/bulk-delete',      [MessageController::class, 'bulkDelete'])->name('messages.bulk-delete');

        // Pengaturan Konten (dengan upload foto)
        Route::get('pengaturan/beranda',  [SettingController::class, 'home'])->name('settings.home');
        Route::post('pengaturan/beranda', [SettingController::class, 'updateHome'])->name('settings.home.update');
        Route::get('pengaturan/tentang',  [SettingController::class, 'about'])->name('settings.about');
        Route::post('pengaturan/tentang', [SettingController::class, 'updateAbout'])->name('settings.about.update');
        Route::get('pengaturan/kontak',   [SettingController::class, 'contact'])->name('settings.contact');
        Route::post('pengaturan/kontak',  [SettingController::class, 'updateContact'])->name('settings.contact.update');
        Route::get('pengaturan/program',  [SettingController::class, 'programs'])->name('settings.programs');
        Route::post('pengaturan/program', [SettingController::class, 'updatePrograms'])->name('settings.programs.update');
        Route::get('pengaturan/kegiatan', [SettingController::class, 'activities'])->name('settings.activities');
        Route::post('pengaturan/kegiatan',[SettingController::class, 'updateActivities'])->name('settings.activities.update');
        Route::get('pengaturan/mitra',    [SettingController::class, 'partners'])->name('settings.partners');
        Route::post('pengaturan/mitra',   [SettingController::class, 'updatePartners'])->name('settings.partners.update');
    });
});
