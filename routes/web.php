<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeituraController;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/leitura', [LeituraController::class, 'store']);

Route::view('/', 'scanner');
