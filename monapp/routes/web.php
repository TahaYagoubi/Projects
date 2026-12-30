<?php

use Illuminate\Support\Facades\Route;
use APP\Http\Controllers\EtudiantController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/bonjour/{nom}', function ($nom) {
    return view('bonjour', ['nom' => $nom]);
});
