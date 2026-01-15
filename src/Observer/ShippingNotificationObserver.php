<?php

namespace DesignPatterns\Observer;

use SplObserver;

/**
 * Observer para notificar al sistema de envíos
 */
class ShippingNotificationObserver implements SplObserver
{
    public function __construct(
        private readonly ShippingService $shippingService
    ) {}

    public function update(\SplSubject $subject): void
    {
        assert($subject instanceof OrderSubject);

        if ($subject->getEvent() !== 'order.completed') {
            return;
        }

        $order = $subject->getOrder();
        if ($order === null) {
            return;
        }

        $this->notifyShipping($order);
    }

    private function notifyShipping(Order $order): void
    {
        echo sprintf(
            "[SHIPPING] Creando orden de envío para pedido #%d\n",
            $order->getId()
        );

        $this->shippingService->createShipment($order);
    }
}
