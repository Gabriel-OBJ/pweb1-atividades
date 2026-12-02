<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

/**
 * Representa produtos comercializados por peso (kg) a granel.
 * Aplica desconto automático de atacado para compras a partir de 5kg.
 */
class ProdutoPorPeso extends Produto
{
    private float $descontoKg;

    public function __construct(int $id, string $nome, float $precoBase, float $descontoKg = 0.10)
    {
        parent::__construct($id, $nome, $precoBase);
        $this->descontoKg = $descontoKg;
    }

    public function getDescontoKg(): float
    {
        return $this->descontoKg;
    }

    public function calcularPreco(float $quantidade): float
    {
        if ($quantidade <= 0.0) {
            throw new Exception('O peso do produto deve ser superior a zero.');
        }

        $bruto = $this->precoBase * $quantidade;

        if ($quantidade >= 5.0) {
            return $bruto * (1.0 - $this->descontoKg);
        }

        return $bruto;
    }

    public function paraArray(): array
    {
        $dados = parent::paraArray();
        $dados['tipo'] = 'PorPeso';
        $dados['descontoKg'] = $this->descontoKg;

        return $dados;
    }
}
