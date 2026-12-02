<?php

namespace App\Http\Controllers;

use App\Domain\ItemPedido;
use App\Domain\Pedido;
use App\Domain\Produto;
use App\Domain\ProdutoPorPeso;
use App\Domain\ProdutoUnitario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PedidoController extends Controller
{
    /**
     * @return Produto[]
     */
    private function produtosDisponiveis(): array
    {
        return [
            1 => new ProdutoPorPeso(1, 'Queijo coalho artesanal', 38.00, 0.10),
            2 => new ProdutoUnitario(2, 'Mel de abelha silvestre (500ml)', 28.00, 'Garrafa de vidro'),
            3 => new ProdutoPorPeso(3, 'Carne de sol do sertão', 54.00, 0.15),
            4 => new ProdutoUnitario(4, 'Rapadura tradicional', 6.50, 'Pacote unitário'),
        ];
    }

    public function index(): View
    {
        return view('pedidos.index', [
            'pedidos' => session('pedidos', []),
        ]);
    }

    public function create(): View
    {
        return view('pedidos.create', [
            'produtos' => $this->produtosDisponiveis(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'cliente' => 'required|min:3',
            'produto_id' => 'required|integer|in:1,2,3,4',
            'quantidade' => 'required|numeric|min:1',
        ]);

        $produtos = $this->produtosDisponiveis();
        $produto = $produtos[(int) $dados['produto_id']];
        $proximoId = count(session('pedidos', [])) + 1;

        $pedido = new Pedido($proximoId, $dados['cliente']);
        $pedido->adicionarItem(new ItemPedido($produto, (float) $dados['quantidade']));

        session()->push('pedidos', $pedido);

        return redirect()->route('pedidos.index')
            ->with('sucesso', 'Pedido cadastrado!');
    }

    public function show(string $id): View
    {
        $pedidos = session('pedidos', []);
        if (! ctype_digit($id) || ! isset($pedidos[(int) $id])) {
            abort(404);
        }

        return view('pedidos.show', [
            'indice' => (int) $id,
            'pedido' => $pedidos[(int) $id],
        ]);
    }

    public function edit(string $id): void
    {
        abort(404);
    }

    public function update(Request $request, string $id): void
    {
        abort(404);
    }

    public function destroy(string $id): RedirectResponse
    {
        $pedidos = session('pedidos', []);
        if (! ctype_digit($id) || ! isset($pedidos[(int) $id])) {
            abort(404);
        }

        unset($pedidos[(int) $id]);
        session(['pedidos' => array_values($pedidos)]);

        return redirect()->route('pedidos.index')
            ->with('sucesso', 'Pedido excluído!');
    }
}
