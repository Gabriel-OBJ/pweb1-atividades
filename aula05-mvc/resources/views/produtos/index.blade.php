@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos da Feira Digital do Sertão</h1>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Preço</th>
                <th>Observação</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td>{{ $produto['nome'] }}</td>
                    <td>R$ {{ number_format($produto['preco'], 2, ',', '.') }}</td>
                    <td>
                        @if ($produto['preco'] > 30)
                            <span class="destaque">Destaque</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Nenhum produto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
