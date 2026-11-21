<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'mahasiswa.index');


Route::get('/mahasiswa', [App\Http\Controllers\MahasiswaController::class, 'index'])->name('mahasiswa.index');

// Route pelengkap
Route::view('/dashboard', 'dashboard');
Route::view('/form', 'form');
Route::view('/login', 'login');