<?php

use App\Http\Controllers\ApprovalCutiController;
use App\Http\Controllers\CutiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/cuti', [CutiController::class, 'index'])->name('cuti.index');
    Route::get('/cuti/create', [CutiController::class, 'create'])->name('cuti.create');
    Route::post('/cuti', [CutiController::class, 'store'])->name('cuti.store');
    Route::get('/cuti/cetak/{id}', [CutiController::class, 'cetak'])->name('cuti.cetak');

    Route::get('/approval-cuti', [ApprovalCutiController::class, 'index'])
        ->name('approval.cuti');

    Route::post('/approval-cuti/{id}', [ApprovalCutiController::class, 'approve'])
        ->name('approval.cuti.approve');
        Route::get('/dashboard', function () {
    $role = auth()->user()->role;

    if ($role === 'admin') return view('dashboard.admin');
    if ($role === 'pimpinan') return view('dashboard.pimpinan');
    return view('dashboard.pegawai');
})->middleware('auth')->name('dashboard');

});
