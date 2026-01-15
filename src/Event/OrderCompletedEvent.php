<?php

namespace DesignPatterns\Event;

use DateTimeImmutable;
use DesignPatterns\Observer\Order;

/**
 * Evento de pedido completado
 */
class OrderCompletedEvent extends Event
{
    public function __construct(
        public Order $order,
        public DateTimeImmutable $completedAt
    ) {
    }
}
