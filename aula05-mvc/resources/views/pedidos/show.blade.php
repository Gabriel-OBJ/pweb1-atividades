@extends('layouts.app')

@section('titulo', 'Detalhes do Pedido')

@section('conteudo')
    <h1>Pedido #{{ $pedido->getId() }}</h1>

    <p><strong>Cliente:</strong> {{ $pedido->getCliente() }}</p>
    <p><strong>Data:</strong> {{ $pedido->getData() }}</p>
    <p><strong>Total:</strong> R$ {{ number_format($pedido->calcularTotal(), 2, ',', '.') }}</p>

    <h2>Itens do pedido</h2>
    <table>
        <thead>
            <tr>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedido->getItens() as $item)
                <tr>
                    <td>{{ $item->getProduto()->getNome() }}</td>
                    <td>{{ $item->getQuantidade() }}</td>
                    <td>R$ {{ number_format($item->calcularSubtotal(), 2, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><a class="btn" href="{{ route('pedidos.index') }}">Voltar para pedidos</a></p>
@endsection
