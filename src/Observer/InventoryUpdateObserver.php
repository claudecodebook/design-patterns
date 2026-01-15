<?php

namespace DesignPatterns\Observer;

use SplObserver;

/**
 * Observer para actualizar inventario
 */
class InventoryUpdateObserver implements SplObserver
{
    public function __construct(
        private readonly InventoryService $inventoryService
    ) {
    }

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

        $this->updateInventory($order);
    }

    private function updateInventory(Order $order): void
    {
        echo sprintf(
            "[INVENTORY] Actualizando stock para %d productos del pedido #%d\n",
            count($order->getItems()),
            $order->getId()
        );

        foreach ($order->getItems() as $item) {
            $this->inventoryService->decreaseStock(
                $item->getProductId(),
                $item->getQuantity()
            );
        }
    }
}
