<?php

namespace DesignPatterns\Observer;

/**
 * Entidad OrderItem (Item de Pedido) - Versión simplificada para demostración
 */
class OrderItem
{
    /**
     * @param int $productId
     * @param string $productName
     * @param int $quantity
     * @param float $price
     */
    public function __construct(
        private readonly int $productId,
        private readonly string $productName,
        private readonly int $quantity,
        private readonly float $price
    ) {
    }

    public function getProductId(): int
    {
        return $this->productId;
    }

    public function getProductName(): string
    {
        return $this->productName;
    }

    public function getQuantity(): int
    {
        return $this->quantity;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSubtotal(): float
    {
        return $this->price * $this->quantity;
    }
}
