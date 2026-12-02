@extends('layouts.app')

@section('titulo', 'Cadastrar Produto')

@section('conteudo')
    <h1>Cadastrar Produto</h1>

    <form method="POST" action="{{ route('produtos.store') }}">
        @csrf

        <label>
            Nome
            <input name="nome" value="{{ old('nome') }}">
        </label>
        @error('nome')
            <p class="erro">{{ $message }}</p>
        @enderror

        <label>
            Preço (R$)
            <input name="preco" value="{{ old('preco') }}">
        </label>
        @error('preco')
            <p class="erro">{{ $message }}</p>
        @enderror

        <button type="submit">Cadastrar</button>
    </form>

    <p style="margin-top: 1rem;"><a href="{{ route('produtos.index') }}">Voltar para produtos</a></p>
@endsection
