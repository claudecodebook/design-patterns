<?php

namespace DesignPatterns\Observer;

/**
 * Entidad Invoice (Factura) - Versión simplificada para demostración
 */
class Invoice
{
    /**
     * @param string $number
     * @param int $orderId
     * @param float $total
     * @param \DateTimeInterface $createdAt
     */
    public function __construct(
        private readonly string $number,
        private readonly int $orderId,
        private readonly float $total,
        private readonly \DateTimeInterface $createdAt
    ) {
    }

    public function getNumber(): string
    {
        return $this->number;
    }

    public function getOrderId(): int
    {
        return $this->orderId;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getCreatedAt(): \DateTimeInterface
    {
        return $this->createdAt;
    }
}
