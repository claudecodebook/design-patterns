<?php

namespace DesignPatterns\Event\Listeners;

use DesignPatterns\Event\Event;
use DesignPatterns\Event\EventListenerInterface;
use DesignPatterns\Event\OrderCompletedEvent;
use DesignPatterns\Observer\MailerInterface;

class EmailConfirmationListener implements EventListenerInterface
{
    public function __construct(
        private readonly MailerInterface $mailer
    ) {
    }

    public function handle(Event $event): void
    {
        if (!$event instanceof OrderCompletedEvent) {
            return;
        }

        echo sprintf(
            "[EMAIL] Enviando confirmación del pedido #%d\n",
            $event->order->getId()
        );
    }

    public static function getSubscribedEvents(): array
    {
        return [OrderCompletedEvent::class];
    }
}
