<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo') | Feira Digital do Sertão</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @include('partials.menu')

    <main>
        @if (session('sucesso'))
            <p class="sucesso">{{ session('sucesso') }}</p>
        @endif

        @yield('conteudo')
    </main>

    <footer>Programação Web I | IFCE Campus Boa Viagem</footer>
</body>
</html>
