<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TallerController;

Route::get('/', [TallerController::class, 'index']);
Route::get('/empleados', [TallerController::class, 'empleados']);
Route::get('/ventas', [TallerController::class, 'ventas']);
Route::get('/matematicas', [TallerController::class, 'matematicas']);
Route::get('/exportar-pdf', [TallerController::class, 'exportarPDF']);
Route::get('/enviar-correo', [TallerController::class, 'enviarCorreo']);

Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
