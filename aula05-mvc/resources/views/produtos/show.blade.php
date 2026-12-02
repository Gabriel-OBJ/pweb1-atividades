@extends('layouts.app')

@section('titulo', $produto->getNome())

@section('conteudo')
    <h1>{{ $produto->getNome() }}</h1>

    <p><strong>ID:</strong> {{ $produto->getId() }}</p>
    <p><strong>Preço base:</strong> R$ {{ number_format($produto->getPrecoBase(), 2, ',', '.') }}</p>
    <p><strong>Simulação para 1 unidade/kg:</strong> R$ {{ number_format($produto->calcularPreco(1), 2, ',', '.') }}</p>
    <p><strong>Simulação para 5 unidades/kg:</strong> R$ {{ number_format($produto->calcularPreco(5), 2, ',', '.') }}</p>

    <p><a class="btn" href="{{ route('produtos.index') }}">Voltar para produtos</a></p>
@endsection
