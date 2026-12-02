# Respostas — Atividades: Rotas, Views e Controllers no Laravel

## Atividade 01: Primeiras rotas

Nesta atividade, adicionei as rotas `/sobre` (retornando texto puro) e `/contato` (retornando a view `resources/views/contato.blade.php`) em `routes/web.php`, criei a view `contato.blade.php` e testei ambas as URLs com `curl.exe -i` e `php artisan route:list`.

### Saída do `curl.exe -i http://127.0.0.1:8000/sobre`

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:18:46 GMT
Set-Cookie: XSRF-TOKEN=...
Set-Cookie: laravel-session=...

Sistema da Feira Digital do Sertão
```

### Saída do `curl.exe -i http://127.0.0.1:8000/contato`

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:18:46 GMT
Set-Cookie: XSRF-TOKEN=...
Set-Cookie: laravel-session=...

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Contato | Feira Digital do Sertão</title>
</head>
<body>
    <h1>Contato</h1>
    <p>Entre em contato com a Feira Digital do Sertão pelo e-mail: contato@feiradosertao.ifce.edu.br</p>
</body>
</html>
```

### Saída do `php artisan route:list`

```text
  GET|HEAD   / ..................................................................................................... routes/web.php:5
  GET|HEAD   contato .............................................................................................. routes/web.php:13
  GET|HEAD   sobre ................................................................................................. routes/web.php:9
  GET|HEAD   storage/{path} ................ storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvid…
  PUT        storage/{path} ................ storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServic…
  GET|HEAD   up .............................................................................. Illuminate\Foundation › HealthCheck

                                                                                                                 Showing [6] routes
```

### Perguntas

**Qual é o Content-Type da rota `/sobre`? E da `/contato`? Por que são iguais, se uma devolve texto e a outra uma view?**
Ambas retornam `Content-Type: text/html; charset=utf-8`. Elas são iguais porque, por padrão, quando uma rota do Laravel devolve uma string simples ou uma view renderizada, o framework encapsula o conteúdo em um objeto `Response` HTTP cujo tipo MIME padrão é `text/html; charset=utf-8`.

**Na saída do `route:list`, o que significa cada coluna?**
- **1ª coluna (`GET|HEAD`, `PUT`)**: os métodos/verbos HTTP que a rota aceita.
- **2ª coluna (`/`, `contato`, `sobre`, `up`)**: a URI (caminho da URL) registrada para a rota.
- **3ª coluna (`storage.local`, etc., quando presente)**: o nome atribuído à rota (vazio nas rotas sem `->name(...)`).
- **4ª coluna (`routes/web.php:5`, `Illuminate\Foundation › HealthCheck`)**: a ação executada pela rota — seja o arquivo e a linha da função anônima (closure) ou o controller/classe e método responsáveis por responder à requisição.

---

## Atividade 02: Parâmetros na rota

Nesta atividade, adicionei a rota `/produtos/{id}` com restrição numérica (`whereNumber('id')`) e a rota `/saudacao/{nome?}` com parâmetro opcional e valor padrão `'visitante'`. Testei os quatro endereços com `curl.exe -i`.

### Saída do `curl.exe -i http://127.0.0.1:8000/produtos/7`

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:19:19 GMT

Detalhes do produto número 7
```

### Saída do `curl.exe -i http://127.0.0.1:8000/produtos/abc`

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 16:19:19 GMT
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Not Found</title>
...
```

### Saída do `curl.exe -i http://127.0.0.1:8000/saudacao`

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:19:20 GMT

Olá, visitante!
```

### Saída do `curl.exe -i http://127.0.0.1:8000/saudacao/Ana`

```text
HTTP/1.1 200 OK
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Content-Type: text/html; charset=utf-8
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:19:20 GMT

Olá, Ana!
```

### Perguntas

**Por que `/produtos/abc` devolve 404? Qual trecho do código causa isso?**
Devolve **404 Not Found** porque `->whereNumber('id')` restringe o parâmetro `{id}` para aceitar apenas dígitos (`[0-9]+`). Como `abc` não é numérico, a rota não casa com a requisição e o Laravel responde com 404.

**O que o `?` em `{nome?}` muda?**
O `?` indica que o parâmetro `nome` na URL é **opcional**, permitindo que a rota responda tanto para `/saudacao/Ana` quanto para `/saudacao` sem parâmetro.

**O que acontece se você tirar o `= 'visitante'` e acessar `/saudacao`?**
Ocorrerá um erro **500 Internal Server Error** (`ArgumentCountError: Too few arguments to function`), pois a rota aceita `/saudacao` sem o parâmetro, mas a função anônima exige `$nome` sem ter um valor padrão definido.

---

## Atividade 03: Rotas nomeadas, redirecionamento e 404 próprio

Nesta atividade, nomeei a rota `sobre`, adicionei o link `<a href="{{ route('sobre') }}">Sobre o sistema</a>` na view `contato.blade.php`, configurei `Route::redirect('/inicio', '/')` e `Route::fallback(...)` retornando status 404 personalizado, e testei a alteração da URL para `/quem-somos` mantendo o nome `sobre`.

### Saída do `curl.exe -i http://127.0.0.1:8000/inicio`

```text
HTTP/1.1 302 Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:19:52 GMT
Location: /
Content-Type: text/html; charset=utf-8

<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="refresh" content="0;url='/'" />

        <title>Redirecting to /</title>
    </head>
    <body>
        Redirecting to <a href="/">/</a>.
    </body>
</html>
```

### Saída do `curl.exe -i http://127.0.0.1:8000/qualquer-coisa`

```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Cache-Control: no-cache, private
Date: Wed, 02 Dec 2026 16:19:53 GMT
Content-Type: text/html; charset=utf-8

Essa página não existe no sistema da Feira.
```

### Teste após mudar `/sobre` para `/quem-somos`

Ao acessar `/contato`, o link gerado por `{{ route('sobre') }}` passou automaticamente a apontar para `http://127.0.0.1:8000/quem-somos`, abrindo normalmente a página `Sistema da Feira Digital do Sertão` com status `200 OK`.

### Perguntas

**Na saída de `/inicio`, qual é o status e qual cabeçalho diz para onde ir? Onde vimos isso na Aula 01?**
O status é **302 Found** e o cabeçalho que indica o destino é `Location: /`. Vimos isso na Aula 01 ao estudar os códigos de status HTTP da família `3xx` (redirecionamentos) e os cabeçalhos de resposta do protocolo HTTP.

**Por que o link continuou funcionando depois que a URL mudou?**
Porque o link na view `contato.blade.php` foi gerado com o helper `route('sobre')`, que resolve a URL dinamicamente a partir do **nome** da rota (`sobre`) em vez de fixar o caminho `/sobre` no HTML.
