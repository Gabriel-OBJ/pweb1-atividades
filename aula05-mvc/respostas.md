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

---

## Atividade 04: Verbos HTTP e os erros 405 e 419

Nesta atividade, adicionei a rota `Route::post('/mensagem', ...)` em `routes/web.php` e testei requisições `GET` e `POST` para `/mensagem`.

### Teste `GET http://127.0.0.1:8000/mensagem`

Como a rota `Route::fallback(...)` da Atividade 03 estava ativa em `routes/web.php`, ela interceptou a requisição `GET /mensagem` antes da verificação de método não permitido, retornando **404 Not Found** com o texto personalizado (`Essa página não existe no sistema da Feira.`). Sem o `Route::fallback`, o Laravel retorna **405 Method Not Allowed** com a mensagem: `The GET method is not supported for route mensagem. Supported methods: POST.`

### Saída do `curl.exe -i -X POST http://127.0.0.1:8000/mensagem`

```text
HTTP/1.1 419 unknown status
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 16:20:26 GMT
Content-Type: text/html; charset=utf-8
Set-Cookie: laravel-session=...

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Page Expired</title>
...
```

### Tabela de situações

| Situação | Status | O que significa |
| --- | --- | --- |
| GET em `/sobre` | 404 (após mudar para `/quem-somos`) / 200 (antes) | A rota `/sobre` foi renomeada na URL para `/quem-somos` na Atividade 03, então `/sobre` passou a cair no fallback 404 (antes disso retornava 200 OK). |
| GET em `/inicio` | 302 | Redirecionamento temporário (`Location: /`) configurado com `Route::redirect`. |
| GET em `/produtos/abc` | 404 | A restrição `whereNumber('id')` rejeita valores não numéricos. |
| GET em `/mensagem` | 404 (com fallback) / 405 (sem fallback) | A rota `/mensagem` só aceita `POST`; com o `fallback` ativo o `GET` cai no 404 personalizado, e sem ele gera `405 Method Not Allowed`. |
| POST em `/mensagem` pelo curl | 419 | Página expirada (`Page Expired`) porque a requisição `POST` foi enviada sem o token CSRF válido. |

### Perguntas

**O POST pelo curl devolveu 419. Que proteção é essa? Qual cookie da atividade 02 da aula anterior tem relação com ela?**
É a proteção contra **CSRF (Cross-Site Request Forgery)**. O cookie relacionado é o `XSRF-TOKEN` (além do `laravel-session`, que armazena o token CSRF da sessão no servidor).

**Como um formulário da sua própria página consegue passar por essa proteção?**
Incluindo a diretiva `@csrf` dentro da tag `<form>`, que gera um campo oculto `<input type="hidden" name="_token" value="...">` com o token CSRF válido da sessão atual.

---

## Atividade 05: Um layout para todas as páginas

Nesta atividade, criei o layout base `resources/views/layouts/app.blade.php`, o menu parcial `resources/views/partials/menu.blade.php`, a folha de estilos `public/css/estilo.css` e adaptei as views `inicio.blade.php`, `sobre.blade.php` e `contato.blade.php` para estenderem o layout com `@extends` e `@section`.

### Teste sem `@endsection`

Ao remover `@endsection` de `contato.blade.php`, o Blade não encerrou o buffer da seção `conteudo` antes de renderizar o layout pai: o conteúdo (`<h1>Contato</h1>...`) foi exibido **antes** do `<!DOCTYPE html>` e a tag `<main>` ficou vazia. Após o teste, o `@endsection` foi restaurado.

### Perguntas

**O HTML que o navegador recebeu (`Ctrl+U`) tem `@extends` ou `@yield`? Por quê? Quem transformou o Blade em HTML?**
Não. O navegador recebe apenas HTML puro (`<!DOCTYPE html>`, `<header>`, `<main>`, `<footer>`, etc.). Isso acontece porque quem processa e compila as diretivas Blade (`@extends`, `@yield`, `@section`, `@include`) em PHP e depois em HTML é o **motor de templates Blade no servidor** (Laravel), antes de enviar a resposta HTTP ao navegador.

**Por que o CSS fica em `public/css`, e não em `resources/views`?**
Porque a pasta `public/` é a raiz pública do servidor web (DocumentRoot), acessível diretamente pelo navegador via URL (`http://127.0.0.1:8000/css/estilo.css`). Já `resources/views/` fica fora da área pública por segurança e contém apenas templates que são processados no servidor.

**O que acontece se você esquecer o `@endsection`?**
O buffer aberto por `@section('conteudo')` não é fechado antes da renderização do layout pai, fazendo com que o conteúdo da seção vaze antes do `<!DOCTYPE html>` e o `@yield('conteudo')` dentro de `<main>` fique vazio.

---

## Atividade 06: Dados na view, diretivas e segurança

Nesta atividade, adicionei o link **Produtos** ao menu (`partials/menu.blade.php`), criei a rota `produtos.index` em `routes/web.php` enviando um array de produtos para `resources/views/produtos/index.blade.php`, utilizei `@forelse` com `@if ($produto['preco'] > 30)` para destacar itens acima de R$ 30,00, testei o bloco `@empty` com lista vazia (`Nenhum produto cadastrado.`) e realizei o teste de segurança XSS.

### Teste de segurança (XSS)

- Com `{{ $produto['nome'] }}`: o HTML gerado escapou as tags (`<td>&lt;script&gt;alert(&#039;invadido&#039;)&lt;/script&gt;</td>`), exibindo o texto literalmente na tabela sem executar JavaScript.
- Com `{!! $produto['nome'] !!}`: o HTML gerado manteve a tag bruta (`<td><script>alert('invadido')</script></td>`), executando o script no navegador. Em seguida, o código foi restaurado para `{{ }}` e o item malicioso foi removido.

### Perguntas

**Qual a diferença entre `{{ }}` e `{!! !!}`? Qual função da Aula 02 o `{{ }}` usa por baixo?**
`{{ }}` escapa automaticamente caracteres especiais HTML antes de imprimir na página, prevenindo ataques XSS. Já `{!! !!}` imprime o conteúdo bruto sem nenhum escape (interpretando tags HTML/JS). Por baixo dos panos, o `{{ }}` usa a função `htmlspecialchars()` do PHP (por meio do helper `e()` do Laravel).

**Por que usar `@forelse` em vez de `@foreach` com um `@if` separado?**
Porque `@forelse` combina o laço de repetição e a verificação de lista vazia (`@empty`) em uma única estrutura mais limpa, legível e concisa, evitando um `if (count($lista) === 0)` antes do `foreach`.

---

## Atividade 07: Tirando a lógica das rotas

Nesta atividade, criei o controller `App\Http\Controllers\PaginaController` com `php artisan make:controller PaginaController`, implementei os métodos `inicio()`, `sobre()` e `contato()` retornando suas respectivas views, e atualizei `routes/web.php` para apontar as rotas para o controller mantendo os nomes.

### Saída do `php artisan route:list`

```text
  GET|HEAD   / ..................................................................................... inicio › PaginaController@inicio
  GET|HEAD   contato ............................................................................. contato › PaginaController@contato
  ANY        inicio .......................................................................... Illuminate\Routing › RedirectController
  POST       mensagem ............................................................................................... routes/web.php:30
  GET|HEAD   produtos .............................................................................. produtos.index › routes/web.php:10
  GET|HEAD   produtos/{id} ......................................................................................... routes/web.php:20
  GET|HEAD   saudacao/{nome?} ...................................................................................... routes/web.php:24
  GET|HEAD   sobre ................................................................................... sobre › PaginaController@sobre
  GET|HEAD   storage/{path} ................ storage.local › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServiceProvid…
  PUT        storage/{path} ................ storage.local.upload › vendor/laravel/framework/src/Illuminate/Filesystem/FilesystemServic…
  GET|HEAD   up .............................................................................. Illuminate\Foundation › HealthCheck
  GET|HEAD   {fallbackPlaceholder} .................................................................................. routes/web.php:34

                                                                                                                 Showing [12] routes
```

### Teste de erro com método inexistente (`'sobr'`)

Ao alterar `[PaginaController::class, 'sobre']` para `[PaginaController::class, 'sobr']` e acessar `/sobre`, o Laravel retornou status `500 Internal Server Error` com a exceção:

```text
Error: Call to undefined method App\Http\Controllers\PaginaController::sobr()
```

Após registrar o erro, o nome do método foi corrigido para `'sobre'`.

### Perguntas

**O que mudou na coluna de ação do `route:list`?**
Na Atividade 01, a coluna de ação mostrava o arquivo e a linha da função anônima (por exemplo, `routes/web.php:9`). Agora, ela mostra o nome da rota seguido do controller e do método executados (por exemplo, `sobre › PaginaController@sobre`).

**Qual é o namespace do `PaginaController`? Por que ele bate com a pasta onde o arquivo está?**
O namespace é `App\Http\Controllers`. Ele bate com a pasta `app/Http/Controllers/` por causa do padrão de autoload **PSR-4** configurado no `composer.json` do Laravel, que mapeia o prefixo de namespace `App\` para o diretório `app/`.

**O que acontece se você errar o nome do método na rota (por exemplo, `'sobr'`)?**
O Laravel tenta invocar o método inexistente no controller e lança um erro `500 Internal Server Error` (`Call to undefined method App\Http\Controllers\PaginaController::sobr()`).

---

## Atividade 08: Um controller para o seu tema

Nesta atividade, trouxe as classes de domínio do meu projeto **Feira Digital do Sertão** (`Produto`, `ProdutoUnitario`, `ProdutoPorPeso`, `ItemPedido` e `Pedido`) para `app/Domain` com o namespace `App\Domain`, criei o `ProdutoController` com os métodos `produtos()` (privado, retornando 4 objetos de `ProdutoPorPeso` e `ProdutoUnitario`), `index()` e `show(int $id)`, atualizei `routes/web.php` para `produtos.index` e `produtos.show`, e criei as views usando os getters e o método polimórfico `calcularPreco(5)`.

### Saídas do `curl.exe -i`

**`GET http://127.0.0.1:8000/produtos`** (`200 OK`):
Lista os 4 produtos (`Queijo coalho artesanal`, `Mel de abelha silvestre (500ml)`, `Carne de sol do sertão` e `Rapadura tradicional`) com seus valores calculados via `$produto->calcularPreco(5)` (R$ 171,00, R$ 140,00, R$ 229,50 e R$ 32,50).

**`GET http://127.0.0.1:8000/produtos/1`** (`200 OK`):
Exibe os detalhes do produto `Queijo coalho artesanal` (ID 1, preço base R$ 38,00, simulação 1 kg R$ 38,00 e simulação 5 kg R$ 171,00 com desconto).

**`GET http://127.0.0.1:8000/produtos/99`**:
```text
HTTP/1.1 404 Not Found
Host: 127.0.0.1:8000
Connection: close
X-Powered-By: PHP/8.4.24
Cache-Control: no-cache, private
date: Wed, 02 Dec 2026 16:25:00 GMT
Content-Type: text/html; charset=utf-8
```

### Perguntas

**Na listagem, o mesmo método dá resultados diferentes para cada item. Que conceito da Aula 03 é esse?**
É o **polimorfismo** (por meio de sobrescrita de método). Tanto `ProdutoUnitario` quanto `ProdutoPorPeso` herdam de `Produto` e sobrescrevem o método `calcularPreco(float $quantidade)`: `ProdutoUnitario` apenas multiplica pela quantidade inteira, enquanto `ProdutoPorPeso` aplica desconto de atacado quando o peso é maior ou igual a 5 kg.

**O que o `abort(404)` faz? Qual status aparece no `curl.exe -i` de `/produtos/99`?**
O `abort(404)` interrompe a execução do controller lançando uma exceção HTTP 404 (`NotFoundHttpException`), fazendo o Laravel devolver a página de erro **404 Not Found**. No `curl.exe -i` de `/produtos/99` aparece `HTTP/1.1 404 Not Found`.

**Quem chama o seu controller? Descreva o caminho desde a URL até a view.**
O fluxo funciona assim:
1. O navegador envia uma requisição HTTP (ex: `GET /produtos/1`) para `public/index.php` (ponto de entrada do Laravel).
2. O kernel/roteador do Laravel consulta `routes/web.php`, encontra a rota `produtos.show` correspondente e valida a restrição `whereNumber('id')`.
3. O roteador instancia `ProdutoController` e chama o método `show(1)`.
4. O controller busca o objeto `Produto` correspondente, retorna `view('produtos.show', ['produto' => $produto])`.
5. O motor Blade compila/renderiza `resources/views/produtos/show.blade.php` dentro do layout `layouts/app.blade.php` e devolve a resposta HTML final com status `200 OK`.

---

## Atividade 09: Formulário com validação

Nesta atividade, adicionei as rotas `produtos.create` (`GET /produtos/create`) e `produtos.store` (`POST /produtos`), criei os métodos `create()` e `store(Request $request)` no `ProdutoController` e a view `resources/views/produtos/create.blade.php` com `@csrf`, `old()` e `@error`. Também ajustei `'serialization' => 'php'` em `config/session.php` para que o Laravel 13 serialize corretamente os objetos `ProdutoUnitario` na sessão.

### Testes realizados

1. **Envio com campos vazios:** redirecionou de volta ao formulário exibindo os erros de validação:
   - `The nome field is required.`
   - `The preco field is required.`
2. **Envio com preço `abc`:** manteve o campo `nome` preenchido (`value="Doce de leite"`) via `old('nome')` e exibiu o erro:
   - `The preco field must be a number.`
3. **Envio correto (`Doce de leite`, `18.50`):** redirecionou (`302 Found`) para `/produtos`, exibiu a mensagem `Cadastro realizado!` e listou `Doce de leite` na tabela.
4. **Envio sem `@csrf`:** o Laravel bloqueou a requisição retornando `HTTP/1.1 419 unknown status` (`Page Expired`). Após o teste, o `@csrf` foi mantido no formulário.

### Perguntas

**Quando a validação falha, por que os campos continuam preenchidos? Quem faz isso?**
Porque o `$request->validate(...)` redireciona automaticamente de volta para o formulário gravando os dados enviados na sessão (flash data). Na view, o helper `old('nome')` e `old('preco')` recupera esses valores da sessão anterior e os preenche no atributo `value` dos `<input>`.

**Por que o `store` redireciona em vez de mostrar uma view diretamente?**
Para evitar o reenvio duplicado do formulário caso o usuário atualize a página (F5) — padrão conhecido como **PRG (Post/Redirect/Get)**. Com o redirecionamento, o navegador faz um novo `GET /produtos`, e apertar F5 apenas recarrega a listagem com segurança.

**Os itens cadastrados continuam lá depois que você fecha o navegador? Por quê? O que vai resolver isso nas próximas aulas?**
Não (ou apenas enquanto o cookie de sessão for válido, sendo perdidos quando a sessão expira ou em outro navegador/dispositivo), porque eles estão armazenados apenas na **sessão** do usuário, e não persistidos de forma permanente. Nas próximas aulas, isso será resolvido utilizando um **banco de dados** (com Models/Eloquent e migrations).

---

## Atividade 10: Um CRUD com resource controller

Nesta atividade, criei o resource controller `PedidoController` (`php artisan make:controller PedidoController --resource`) utilizando as classes de composição `Pedido` e `ItemPedido` do domínio da Feira Digital do Sertão, registrei as 7 rotas com `Route::resource('pedidos', PedidoController::class)`, adicionei o link **Pedidos** no menu e implementei `index`, `create`, `store`, `show` e `destroy` com armazenamento em sessão e validação.

### Saída do `php artisan route:list --name=pedidos`

```text
  GET|HEAD   pedidos .............................................................................. pedidos.index › PedidoController@index
  POST       pedidos .............................................................................. pedidos.store › PedidoController@store
  GET|HEAD   pedidos/create ..................................................................... pedidos.create › PedidoController@create
  GET|HEAD   pedidos/{pedido} ....................................................................... pedidos.show › PedidoController@show
  PUT|PATCH  pedidos/{pedido} ................................................................... pedidos.update › PedidoController@update
  DELETE     pedidos/{pedido} ................................................................... pedidos.destroy › PedidoController@destroy
  GET|HEAD   pedidos/{pedido}/edit .................................................................. pedidos.edit › PedidoController@edit

                                                                                                                 Showing [7] routes
```

### Tabela das rotas do resource controller

| Método do controller | Verbo HTTP | URI | Nome da rota | Para que serve |
| --- | --- | --- | --- | --- |
| `index` | `GET\|HEAD` | `pedidos` | `pedidos.index` | Listar todos os pedidos cadastrados |
| `create` | `GET\|HEAD` | `pedidos/create` | `pedidos.create` | Exibir o formulário de criação de pedido |
| `store` | `POST` | `pedidos` | `pedidos.store` | Validar e salvar o novo pedido enviado pelo formulário |
| `show` | `GET\|HEAD` | `pedidos/{pedido}` | `pedidos.show` | Exibir os detalhes e itens de um pedido específico |
| `edit` | `GET\|HEAD` | `pedidos/{pedido}/edit` | `pedidos.edit` | Exibir o formulário de edição de um pedido |
| `update` | `PUT\|PATCH` | `pedidos/{pedido}` | `pedidos.update` | Atualizar os dados de um pedido existente |
| `destroy` | `DELETE` | `pedidos/{pedido}` | `pedidos.destroy` | Excluir um pedido específico |

### Testes realizados

- **Listagem vazia (`GET /pedidos`):** exibiu `Nenhum pedido cadastrado.`
- **Cadastro (`POST /pedidos`):** cadastrou pedido para `Maria das Dores` com `5` kg de `Queijo coalho artesanal`, redirecionou com `Pedido cadastrado!` e calculou o total polimórfico `R$ 171,00`.
- **Detalhes (`GET /pedidos/0`):** exibiu `Pedido #1`, cliente `Maria das Dores`, total `R$ 171,00` e a tabela de itens.
- **Exclusão pelo formulário:** removeu o pedido da sessão e redirecionou com `Pedido excluído!`.
- **`curl.exe -i -X DELETE http://127.0.0.1:8000/pedidos/0`:** retornou `HTTP/1.1 419 unknown status` (`Page Expired`).

### Perguntas

**HTML só envia formulários com GET ou POST. Como o Laravel sabe que o botão de excluir é um DELETE?**
Por meio do **method spoofing**: a diretiva `@method('DELETE')` gera um campo oculto `<input type="hidden" name="_method" value="DELETE">` dentro do formulário `POST`. Ao receber a requisição, o Laravel lê `_method` e a roteia para a ação `DELETE` (`PedidoController@destroy`).

**Qual status o `curl.exe -X DELETE` devolveu? Por quê?**
Devolveu **419** (`Page Expired`), porque as rotas registradas em `routes/web.php` passam pelo middleware de proteção CSRF (`VerifyCsrfToken`), que exige um token válido para métodos que alteram estado (`POST`, `PUT`, `PATCH`, `DELETE`). Como o `curl` enviou o `DELETE` sem token CSRF nem cookie de sessão, o Laravel bloqueou a requisição.

**Compare: quantas linhas de rota você escreveu na atividade 09 para duas ações, e quantas aqui para sete? Que vantagem e que cuidado isso traz?**
Na Atividade 09 foram escritas **2 linhas** para apenas 2 ações (`create` e `store`), enquanto aqui **1 única linha** (`Route::resource`) registrou todas as **7 ações** padronizadas do CRUD. A vantagem é a produtividade e padronização automática de URIs e nomes; o cuidado é que todas as 7 rotas ficam expostas mesmo se você ainda não tiver implementado todas (como `edit` e `update`), sendo importante usar `->only([...])` ou tratar os métodos não usados (ex.: `abort(404)`).
