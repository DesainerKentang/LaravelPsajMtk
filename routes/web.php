<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\DashboardTugasController;


/*
|--------------------------------------------------------------------------
| Public Pages
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
});

// Landing materi (belum login)
Route::get('/materi/matematika', [MateriController::class, 'landingMatematika'])
    ->name('materi.matematika');

Route::get('/materi/ppkn', [MateriController::class, 'landingPpkn'])
    ->name('materi.ppkn');

/*
|--------------------------------------------------------------------------
| Authenticated User Area (Pelajar)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | MAPEL (INI YANG KEMARIN ERROR)
    |--------------------------------------------------------------------------
    */

    // DETAIL TUGAS (PAKAI ID KUIS)
    Route::get('/dashboard/tugas/{kuis}', [DashboardTugasController::class, 'show'])
    ->name('dashboard.tugas.show');

    Route::post('/dashboard/tugas/{kuis}/submit', [DashboardTugasController::class, 'submit'])
    ->name('dashboard.tugas.submit');
    // LIST MAPEL
    Route::get('/dashboard/mapel', [MapelController::class, 'index'])
    ->name('dashboard.mapel');

    Route::get('/dashboard/tugas/{kuis}/hasil', [DashboardTugasController::class, 'hasil'])
    ->name('dashboard.tugas.hasil');
    Route::get('/kuis/{kuis}/mulai', [KuisController::class, 'mulai'])
    ->name('kuis.mulai');


// DETAIL MAPEL (PAKAI ID)
Route::get('/dashboard/mapel/{id}', [MapelController::class, 'show'])
    ->name('dashboard.mapel.show');

Route::post('/materi/{materi}/selesai', [MateriController::class, 'selesai'])
    ->name('materi.selesai');

Route::get('/materi/{materi}', [MateriController::class, 'show'])
    ->name('materi.show');

Route::post('/materi/{materi}/selesai', [MateriController::class, 'selesai'])
    ->name('materi.selesai');


    /*
    |--------------------------------------------------------------------------
    | MENU DASHBOARD (STATIC UI DULU)
    |--------------------------------------------------------------------------
    */
    Route::get('/dashboard/tugas', [DashboardTugasController::class, 'index'])
    ->name('dashboard.tugas');
    Route::view('/dashboard/evaluasi', 'dashboard.evaluasi')->name('dashboard.evaluasi');
    Route::view('/dashboard/progress', 'dashboard.progress')->name('dashboard.progress');
    Route::view('/dashboard/riwayat', 'dashboard.riwayat')->name('dashboard.riwayat');
    Route::view('/dashboard/kalender', 'dashboard.kalender')->name('dashboard.kalender');
    Route::view('/dashboard/setelan', 'dashboard.setelan')->name('dashboard.setelan');
    Route::view('/dashboard/help', 'dashboard.help')->name('dashboard.help');

    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | MATERI (PAKE DB)
    |--------------------------------------------------------------------------
    */
    Route::get('/materi', [MateriController::class, 'index'])
        ->name('materi.index');

    Route::get('/materi/{materi}', [MateriController::class, 'show'])
        ->name('materi.show');

    /*
    |--------------------------------------------------------------------------
    | KUIS
    |--------------------------------------------------------------------------
    */
    Route::get('/kuis', [KuisController::class, 'index'])
        ->name('kuis.index');

    Route::get('/kuis/{kuis}', [KuisController::class, 'show'])
        ->name('kuis.show');
});

require __DIR__.'/auth.php';
