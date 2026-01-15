<?php

namespace DesignPatterns\Event\Listeners;

use DesignPatterns\Event\Event;
use DesignPatterns\Event\EventListenerInterface;
use DesignPatterns\Event\OrderCompletedEvent;
use DesignPatterns\Observer\InventoryService;

class InventoryUpdateListener implements EventListenerInterface
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {
    }

    public function handle(Event $event): void
    {
        if (!$event instanceof OrderCompletedEvent) {
            return;
        }

        echo sprintf(
            "[INVENTORY] Actualizando stock para pedido #%d\n",
            $event->order->getId()
        );

        foreach ($event->order->getItems() as $item) {
            $this->inventoryService->decreaseStock(
                $item->getProductId(),
                $item->getQuantity()
            );
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [OrderCompletedEvent::class];
    }
}
