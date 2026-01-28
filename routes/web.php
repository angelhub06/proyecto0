<?php

use Illuminate\Support\Facades\Route;

Route::view("/","index")->name('index');
Route::view('/aboute','aboute')->name('aboute');
Route::view('/service','service')->name('service');
Route::view('/contact','contact')->name('contact');
// Route::get("mi ruta","controladorDeLaRuta");
// Route::post();
// Route::put();
// Route::delete();
// Route::patch();