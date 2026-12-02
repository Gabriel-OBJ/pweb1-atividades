@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('conteudo')
    <h1>Pedidos da Feira Digital do Sertão</h1>

    <p><a class="btn" href="{{ route('pedidos.create') }}">Novo pedido</a></p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Data</th>
                <th>Itens</th>
                <th>Total</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pedidos as $indice => $pedido)
                <tr>
                    <td>{{ $pedido->getId() }}</td>
                    <td>{{ $pedido->getCliente() }}</td>
                    <td>{{ $pedido->getData() }}</td>
                    <td>{{ $pedido->calcularTotalItens() }}</td>
                    <td>R$ {{ number_format($pedido->calcularTotal(), 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('pedidos.show', $indice) }}">Detalhes</a>
                        <form class="inline" method="POST" action="{{ route('pedidos.destroy', $indice) }}">
                            @csrf
                            @method('DELETE')
                            <button class="btn-perigo" type="submit">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Nenhum pedido cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
