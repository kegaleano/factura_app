<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FacturaController;


Route::get('/', function () {
    return redirect('/factura');
});


Route::get('/factura', [FacturaController::class, 'index']);


Route::post('/factura', [FacturaController::class, 'calcular']);
