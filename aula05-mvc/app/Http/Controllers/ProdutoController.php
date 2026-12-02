<?php

namespace App\Http\Controllers;

use App\Domain\Produto;
use App\Domain\ProdutoPorPeso;
use App\Domain\ProdutoUnitario;
use Illuminate\View\View;

class ProdutoController extends Controller
{
    /**
     * @return Produto[]
     */
    private function produtos(): array
    {
        return [
            new ProdutoPorPeso(1, 'Queijo coalho artesanal', 38.00, 0.10),
            new ProdutoUnitario(2, 'Mel de abelha silvestre (500ml)', 28.00, 'Garrafa de vidro'),
            new ProdutoPorPeso(3, 'Carne de sol do sertão', 54.00, 0.15),
            new ProdutoUnitario(4, 'Rapadura tradicional', 6.50, 'Pacote unitário'),
        ];
    }

    public function index(): View
    {
        return view('produtos.index', [
            'produtos' => $this->produtos(),
        ]);
    }

    public function show(int $id): View
    {
        foreach ($this->produtos() as $produto) {
            if ($produto->getId() === $id) {
                return view('produtos.show', ['produto' => $produto]);
            }
        }

        abort(404);
    }
}
