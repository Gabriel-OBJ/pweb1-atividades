<?php

namespace App\Http\Controllers;

use App\Domain\Produto;
use App\Domain\ProdutoPorPeso;
use App\Domain\ProdutoUnitario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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

    /**
     * @return Produto[]
     */
    private function todosProdutos(): array
    {
        return array_merge($this->produtos(), session('cadastrados', []));
    }

    public function index(): View
    {
        return view('produtos.index', [
            'produtos' => $this->todosProdutos(),
        ]);
    }

    public function show(int $id): View
    {
        foreach ($this->todosProdutos() as $produto) {
            if ($produto->getId() === $id) {
                return view('produtos.show', ['produto' => $produto]);
            }
        }

        abort(404);
    }

    public function create(): View
    {
        return view('produtos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => 'required|min:3',
            'preco' => 'required|numeric|min:0.01',
        ]);

        $proximoId = count($this->todosProdutos()) + 1;
        $produto = new ProdutoUnitario($proximoId, $dados['nome'], (float) $dados['preco']);
        session()->push('cadastrados', $produto);

        return redirect()->route('produtos.index')
            ->with('sucesso', 'Cadastro realizado!');
    }
}
