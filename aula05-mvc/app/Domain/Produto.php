<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

/**
 * Classe abstrata base para produtos comercializados na Feira Digital do Sertão.
 */
abstract class Produto
{
    protected int $id;
    protected string $nome;
    protected float $precoBase;

    public function __construct(int $id, string $nome, float $precoBase)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->setPrecoBase($precoBase);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getPrecoBase(): float
    {
        return $this->precoBase;
    }

    public function setPrecoBase(float $precoBase): void
    {
        if ($precoBase <= 0.0) {
            throw new Exception('O preço base do produto deve ser maior que zero.');
        }
        $this->precoBase = $precoBase;
    }

    abstract public function calcularPreco(float $quantidade): float;

    public function paraArray(): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'precoBase' => $this->precoBase,
        ];
    }
}
