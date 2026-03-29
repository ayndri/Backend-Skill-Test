<?php

use App\Http\Controllers\TestController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test', [TestController::class, 'index'])->name('test');
Route::get('/soal1', [TestController::class, 'soal1'])->name('soal1');
Route::get('/soal2', [TestController::class, 'soal2'])->name('soal2');
Route::match(['get', 'post'], '/soal3', [TestController::class, 'soal3'])->name('soal3');
