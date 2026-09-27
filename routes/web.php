<?php

use Illuminate\Support\Facades\Route;

use App\Livewire\RegisterPokdakan;
use App\Livewire\CekStatusRegistrasi;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', RegisterPokdakan::class);
Route::get('/cek-status', CekStatusRegistrasi::class);
