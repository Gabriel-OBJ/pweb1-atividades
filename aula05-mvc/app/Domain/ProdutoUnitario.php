<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

/**
 * Representa produtos comercializados por unidade fechada (ex: garrafa de mel, pote de doce).
 */
class ProdutoUnitario extends Produto
{
    private string $tipoEmbalagem;

    public function __construct(int $id, string $nome, float $precoBase, string $tipoEmbalagem = 'Unidade')
    {
        parent::__construct($id, $nome, $precoBase);
        $this->tipoEmbalagem = $tipoEmbalagem;
    }

    public function getTipoEmbalagem(): string
    {
        return $this->tipoEmbalagem;
    }

    public function calcularPreco(float $quantidade): float
    {
        if ($quantidade <= 0.0) {
            throw new Exception('A quantidade para produto unitário deve ser superior a zero.');
        }

        if (floor($quantidade) != $quantidade) {
            throw new Exception('Produtos unitários não aceitam quantidades fracionadas.');
        }

        return $this->precoBase * (int) $quantidade;
    }

    public function paraArray(): array
    {
        $dados = parent::paraArray();
        $dados['tipo'] = 'Unitario';
        $dados['tipoEmbalagem'] = $this->tipoEmbalagem;

        return $dados;
    }
}
