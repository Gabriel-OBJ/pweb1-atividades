<?php

use App\Http\Controllers\PaginaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/sobre', [PaginaController::class, 'sobre'])->name('sobre');
Route::get('/contato', [PaginaController::class, 'contato'])->name('contato');

Route::get('/produtos', function () {
    $produtos = [
        ['nome' => 'Queijo coalho', 'preco' => 35.0],
        ['nome' => 'Rapadura', 'preco' => 6.5],
        ['nome' => 'Mel de abelha', 'preco' => 28.0],
    ];

    return view('produtos.index', ['produtos' => $produtos]);
})->name('produtos.index');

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
