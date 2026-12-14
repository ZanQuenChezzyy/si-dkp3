<?php

use App\Http\Controllers\PokdakanOutputController;
use App\Livewire\CekStatusRegistrasi;
use App\Livewire\RegisterPokdakan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', RegisterPokdakan::class);
Route::get('/cek-status', CekStatusRegistrasi::class);

Route::get('/pokdakan/{kelompok}/formulir', [PokdakanOutputController::class, 'formulir'])
    ->name('pokdakan.formulir');

Route::middleware('auth')->group(function () {
    Route::get('/pokdakan/export-excel', [PokdakanOutputController::class, 'exportAllExcel'])
        ->name('pokdakan.export-excel');

    Route::get('/pokdakan/{kelompok}/export-excel', [PokdakanOutputController::class, 'exportSingleExcel'])
        ->name('pokdakan.export-single-excel');
});
