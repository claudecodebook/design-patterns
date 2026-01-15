<?php

namespace DesignPatterns\Observer;

/**
 * Entidad Order (Pedido) - Versión simplificada para demostración
 */
class Order
{
    /**
     * @param int $id
     * @param int $customerId
     * @param string $customerEmail
     * @param array<OrderItem> $items
     * @param float $total
     */
    public function __construct(
        private readonly int $id,
        private readonly int $customerId,
        private readonly string $customerEmail,
        private readonly array $items,
        private readonly float $total
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getCustomerId(): int
    {
        return $this->customerId;
    }

    public function getCustomerEmail(): string
    {
        return $this->customerEmail;
    }

    /**
     * @return array<OrderItem>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getTotal(): float
    {
        return $this->total;
    }
}
