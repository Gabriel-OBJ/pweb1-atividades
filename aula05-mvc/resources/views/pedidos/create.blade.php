@extends('layouts.app')

@section('titulo', 'Novo Pedido')

@section('conteudo')
    <h1>Novo Pedido</h1>

    <form method="POST" action="{{ route('pedidos.store') }}">
        @csrf

        <label>
            Nome do cliente
            <input name="cliente" value="{{ old('cliente') }}">
        </label>
        @error('cliente')
            <p class="erro">{{ $message }}</p>
        @enderror

        <label>
            Produto
            <select name="produto_id">
                @foreach ($produtos as $produto)
                    <option value="{{ $produto->getId() }}" @selected(old('produto_id') == $produto->getId())>
                        {{ $produto->getNome() }} (R$ {{ number_format($produto->getPrecoBase(), 2, ',', '.') }})
                    </option>
                @endforeach
            </select>
        </label>
        @error('produto_id')
            <p class="erro">{{ $message }}</p>
        @enderror

        <label>
            Quantidade
            <input name="quantidade" value="{{ old('quantidade', 1) }}">
        </label>
        @error('quantidade')
            <p class="erro">{{ $message }}</p>
        @enderror

        <button type="submit">Cadastrar Pedido</button>
    </form>

    <p style="margin-top: 1rem;"><a href="{{ route('pedidos.index') }}">Voltar para pedidos</a></p>
@endsection
