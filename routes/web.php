<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DokterController;

Route::get('/', [DokterController::class, 'index']);
Route::get('/tambah', [DokterController::class, 'create']);
Route::post('/simpan', [DokterController::class, 'store']);
Route::get('/edit/{id}', [DokterController::class, 'edit']);
Route::put('/update/{id}', [DokterController::class, 'update']);
Route::delete('/hapus/{id}', [DokterController::class, 'destroy']);
