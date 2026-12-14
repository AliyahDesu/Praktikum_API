<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminEventController;
use App\Models\Event;

// 1. Halaman utama langsung mengarah ke login
Route::get('/', [LoginController::class, 'create'])->name('login');

// 2. KEMBALIKAN RUTE KOMISI ALIYAH.DESU (NAMA UTUH DAN INDEPENDEN)
Route::get('/commission', function () {
    $commissions = [
        ['type' => 'Headshot Art', 'price' => 70000],
        ['type' => 'Bust Up Art', 'price' => 100000],
        ['type' => 'Half Body Art', 'price' => 120000],
        ['type' => 'Full Body Art', 'price' => 180000],
    ];
    return view('layouts.commission', compact('commissions'));
})->name('commission');

// 3. Rute Proses Form Login & Logout (Password: BelajarPWL2026!)
Route::get('/login', [LoginController::class, 'create']);
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// 4. TUGAS DOSEN: Rute Grup CRUD Admin khusus Panel Event Kampus (Akses lewat /admin/events)
Route::prefix('admin')
    ->middleware(['auth', 'can:manage-events'])
    ->group(function () {
        Route::get('events', [AdminEventController::class, 'index'])->name('events.manage');
        Route::resource('events', AdminEventController::class)
            ->only(['create', 'store', 'edit', 'update', 'destroy'])
            ->names('admin.events');
    });

// 5. TUGAS DOSEN: Rute katalog publik
Route::get('/events', function () {
    $events = Event::orderBy('event_date')->orderBy('id')->get();
    if (view()->exists('events.index')) {
        return view('events.index', compact('events'));
    }
    return "<h3>Halaman Katalog Berhasil Terbuka!</h3>";
})->name('events.index');
