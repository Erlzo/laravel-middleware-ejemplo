<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/zona-adultos', function () {
    return 'Bienvenido a la zona de adultos';
})->middleware('check.age');