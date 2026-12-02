<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/quem-somos', function () {
    return 'Sistema da Feira Digital do Sertão';
})->name('sobre');

Route::get('/contato', function () {
    return view('contato');
});

Route::get('/produtos/{id}', function (int $id) {
    return "Detalhes do produto número {$id}";
})->whereNumber('id');

Route::get('/saudacao/{nome?}', function (string $nome = 'visitante') {
    return "Olá, {$nome}!";
});

Route::redirect('/inicio', '/');

Route::post('/mensagem', function () {
    return 'Mensagem recebida';
});

Route::fallback(function () {
    return response('Essa página não existe no sistema da Feira.', 404);
});
