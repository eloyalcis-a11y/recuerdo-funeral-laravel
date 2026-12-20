<?php

use App\Http\Controllers\AdminMemorialController;
use App\Http\Controllers\MemorialController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MemorialController::class, 'portal'])->name('portal');

Route::get('/pantalla/{slug?}', [MemorialController::class, 'pantalla'])->name('memorial.pantalla');
Route::get('/movil', [MemorialController::class, 'movil'])->name('memorial.movil.default');
Route::get('/m/{slug?}', [MemorialController::class, 'movil'])->name('memorial.movil');

Route::get('/api/memorials/{memorial:slug}/state', [MemorialController::class, 'state'])->name('memorial.state');
Route::post('/m/{memorial:slug}/visit', [MemorialController::class, 'registerVisit'])->name('memorial.visit');
Route::post('/m/{memorial:slug}/photos', [MemorialController::class, 'storePhoto'])->name('memorial.photos.store');
Route::post('/m/{memorial:slug}/condolences', [MemorialController::class, 'storeCondolence'])->name('memorial.condolences.store');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/{slug?}', [AdminMemorialController::class, 'index'])->name('index');
    Route::post('/memorials', [AdminMemorialController::class, 'store'])->name('memorials.store');
    Route::put('/memorials/{memorial:slug}', [AdminMemorialController::class, 'update'])->name('memorials.update');
    Route::patch('/photos/{photo}/toggle', [AdminMemorialController::class, 'togglePhoto'])->name('photos.toggle');
    Route::delete('/photos/{photo}', [AdminMemorialController::class, 'destroyPhoto'])->name('photos.destroy');
    Route::patch('/condolences/{condolence}/toggle', [AdminMemorialController::class, 'toggleCondolence'])->name('condolences.toggle');
    Route::delete('/condolences/{condolence}', [AdminMemorialController::class, 'destroyCondolence'])->name('condolences.destroy');
});
