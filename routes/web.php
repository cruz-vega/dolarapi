<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CotizacionController;

Route::get('/cotizacion', [CotizacionController::class, 'vista']);


Route::get('/', function () {
    return view('welcome');
});
