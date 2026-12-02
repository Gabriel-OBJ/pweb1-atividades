@extends('layouts.app')

@section('titulo', 'Produtos')

@section('conteudo')
    <h1>Produtos da Feira Digital do Sertão</h1>

    <p><a class="btn" href="{{ route('produtos.create') }}">Cadastrar novo produto</a></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço base</th>
                <th>Preço p/ 5 unid./kg</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td>{{ $produto->getId() }}</td>
                    <td>{{ $produto->getNome() }}</td>
                    <td>
                        R$ {{ number_format($produto->getPrecoBase(), 2, ',', '.') }}
                        @if ($produto->getPrecoBase() > 30)
                            <span class="destaque">Destaque</span>
                        @endif
                    </td>
                    <td>R$ {{ number_format($produto->calcularPreco(5), 2, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('produtos.show', $produto->getId()) }}">Detalhes</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Nenhum produto cadastrado.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
