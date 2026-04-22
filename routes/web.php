<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});
Route::get('/autenticación', function () {
    return view('autenticación');
});
Route::get('/crm', function () {
    return view('crm');
});
Route::get('/venta', function () {
    return view('venta');
});
Route::get('/proyecto', function () {
    return view('proyecto');
});
Route::get('/produccion', function () {
    return view('produccion');
});
Route::get('/compra', function () {
    return view('compra');
});
Route::get('/inventario', function () {
    return view('inventario');
});
Route::get('/logistica', function () {
    return view('logistica');
});
Route::get('/rrhh', function () {
    return view('rrhh');
});
Route::get('/contabilidad', function () {
    return view('contabilidad');
});