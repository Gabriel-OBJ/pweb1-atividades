<?php

declare(strict_types=1);

namespace App\Domain;

use Exception;

/**
 * Representa a comanda/pedido de um cliente na Feira Digital do Sertão.
 */
class Pedido
{
    private int $id;
    private string $cliente;
    /** @var ItemPedido[] */
    private array $itens;
    private string $data;

    public function __construct(int $id, string $cliente, string $data = '')
    {
        $this->id = $id;
        $this->setCliente($cliente);
        $this->itens = [];
        $this->data = empty($data) ? date('d/m/Y H:i') : $data;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCliente(): string
    {
        return $this->cliente;
    }

    public function getData(): string
    {
        return $this->data;
    }

    /**
     * @return ItemPedido[]
     */
    public function getItens(): array
    {
        return $this->itens;
    }

    public function setCliente(string $cliente): void
    {
        $nomeFormatado = trim($cliente);
        if (strlen($nomeFormatado) < 3) {
            throw new Exception('O nome do cliente deve conter pelo menos 3 caracteres.');
        }
        $this->cliente = $nomeFormatado;
    }

    public function adicionarItem(ItemPedido $item): void
    {
        $this->itens[] = $item;
    }

    public function calcularTotal(): float
    {
        if (empty($this->itens)) {
            throw new Exception('Não é possível fechar um pedido sem itens.');
        }

        $total = 0.0;
        foreach ($this->itens as $item) {
            $total += $item->calcularSubtotal();
        }

        return $total;
    }

    public function calcularTotalItens(): int
    {
        return count($this->itens);
    }

    public function paraArray(): array
    {
        return [
            'id' => $this->id,
            'cliente' => $this->cliente,
            'data' => $this->data,
            'total' => $this->calcularTotal(),
            'itens' => array_map(fn (ItemPedido $item) => $item->paraArray(), $this->itens),
        ];
    }
}
