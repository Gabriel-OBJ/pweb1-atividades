<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

/**
 * Representa um item pertencente a um pedido, referenciando um Produto e sua quantidade.
 */
class ItemPedido
{
    private Produto $produto;
    private float $quantidade;

    public function __construct(Produto $produto, float $quantidade)
    {
        $this->produto = $produto;
        $this->setQuantidade($quantidade);
    }

    public function getProduto(): Produto
    {
        return $this->produto;
    }

    public function getQuantidade(): float
    {
        return $this->quantidade;
    }

    public function setQuantidade(float $quantidade): void
    {
        if ($quantidade <= 0.0) {
            throw new Exception('A quantidade do item deve ser superior a zero.');
        }
        $this->quantidade = $quantidade;
    }

    public function calcularSubtotal(): float
    {
        return $this->produto->calcularPreco($this->quantidade);
    }

    public function paraArray(): array
    {
        return [
            'produtoId' => $this->produto->getId(),
            'produto' => $this->produto->getNome(),
            'quantidade' => $this->quantidade,
            'subtotal' => $this->calcularSubtotal(),
        ];
    }
}
