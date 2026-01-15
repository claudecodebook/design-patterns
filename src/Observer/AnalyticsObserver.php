<?php

namespace DesignPatterns\Observer;

use SplObserver;

/**
 * Observer para analytics
 */
class AnalyticsObserver implements SplObserver
{
    public function __construct(
        private readonly AnalyticsService $analyticsService
    ) {}

    public function update(\SplSubject $subject): void
    {
        assert($subject instanceof OrderSubject);

        $order = $subject->getOrder();
        $event = $subject->getEvent();

        if ($order === null || $event === null) {
            return;
        }

        $this->trackEvent($order, $event);
    }

    private function trackEvent(Order $order, string $event): void
    {
        echo sprintf(
            "[ANALYTICS] Registrando evento '%s' para pedido #%d\n",
            $event,
            $order->getId()
        );

        $this->analyticsService->track($event, [
            'order_id' => $order->getId(),
            'total' => $order->getTotal(),
            'items_count' => count($order->getItems()),
            'customer_id' => $order->getCustomerId()
        ]);
    }
}