<?php

use Illuminate\Support\Facades\Route;



// 1. Ruta principal (/) que carga la vista 'inicio'
Route::view('/', 'inicio')->name('home');

// 2. Ruta /contacto que carga la vista 'contacto'
Route::view('/contacto', 'contacto')->name('contacto');

// 3. Ruta /acerca que carga la vista 'acerca'
Route::view('/acerca', 'acerca')->name('acerca');