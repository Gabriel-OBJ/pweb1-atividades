@extends('layouts.app')

@section('titulo', 'Contato')

@section('conteudo')
    <h1>Contato</h1>
    <p>Entre em contato com a Feira Digital do Sertão pelo e-mail: contato@feiradosertao.ifce.edu.br</p>
    <p><a href="{{ route('sobre') }}">Sobre o sistema</a></p>
@endsection
