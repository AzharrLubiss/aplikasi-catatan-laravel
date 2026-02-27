<?php

use App\Http\Controllers\CatatanController;
use App\Http\Controllers\KontakkController;
use App\Http\Controllers\ProfileController;
use App\Models\Catatan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/catatan', [CatatanController::class, 'index']
// )->middleware(['auth', 'verified'])->name('catatan');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/catatan/arsip', [CatatanController::class, 'arsip'])->name('catatan.arsip');
    Route::get('/catatan/export', [CatatanController::class, 'export'])->name('catatan.export');
    Route::get('/catatan/import', [CatatanController::class, 'importForm'])->name('catatan.import.form');
    Route::post('/catatan/import', [CatatanController::class, 'import'])->name('catatan.import');


    Route::resource('catatan', CatatanController::class);
    Route::post('/catatan/{id}/archive', [CatatanController::class, 'archive'])->name('catatan.archive');
    Route::post('/catatan/{id}/unarchive', [CatatanController::class, 'unarchive'])->name('catatan.unarchive');


    Route::resource('kontakk', KontakkController::class);
    
});

require __DIR__.'/auth.php';
