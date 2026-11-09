<?php

use App\Livewire\CekStatusRegistrasi;
use App\Livewire\RegisterPokdakan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', RegisterPokdakan::class);
Route::get('/cek-status', CekStatusRegistrasi::class);
