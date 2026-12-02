<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/sobre', function () {
    return 'Sistema da Feira Digital do Sertão';
});

Route::get('/contato', function () {
    return view('contato');
});
