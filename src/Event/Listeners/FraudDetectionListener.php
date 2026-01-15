<?php

namespace DesignPatterns\Event\Listeners;

use DesignPatterns\Event\Event;
use DesignPatterns\Event\EventListenerInterface;
use DesignPatterns\Event\FraudDetectionService;
use DesignPatterns\Event\OrderCompletedEvent;

class FraudDetectionListener implements EventListenerInterface
{
    public function __construct(
        private readonly FraudDetectionService $fraudService
    ) {}

    public function handle(Event $event): void
    {
        if (!$event instanceof OrderCompletedEvent) {
            return;
        }

        // Este listener tiene alta prioridad y puede detener la propagación
        if ($this->fraudService->isSuspicious($event->order)) {
            echo sprintf(
                "[FRAUD] Pedido #%d marcado como sospechoso. Deteniendo procesamiento.\n",
                $event->order->getId()
            );

            $event->stopPropagation();
        }
    }

    public static function getSubscribedEvents(): array
    {
        return [OrderCompletedEvent::class];
    }
}
