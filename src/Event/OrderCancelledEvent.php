<?php

namespace DesignPatterns\Event;

use DateTimeImmutable;
use DesignPatterns\Observer\Order;

/**
 * Evento de pedido cancelado
 */
class OrderCancelledEvent extends Event
{
    public function __construct(
        public Order $order,
        public string $reason,
        public DateTimeImmutable $cancelledAt
    ) {
    }
}
