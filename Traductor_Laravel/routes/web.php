<?php

//use Illuminate\Support\Facades\Route;

//Route::get('/', function () {
//    return view('welcome');
//});

use App\Http\Controllers\TranslatorController;
use Illuminate\Support\Facades\Route;

// Ruta para ver el traductor
Route::get('/', [TranslatorController::class, 'index']);

// Ruta para procesar la traducción
Route::post('/', [TranslatorController::class, 'translate'])->name('translate');