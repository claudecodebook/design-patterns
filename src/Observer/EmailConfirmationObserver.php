<?php

namespace DesignPatterns\Observer;

use SplObserver;

/**
 * Observer para enviar emails de confirmación
 */
class EmailConfirmationObserver implements SplObserver
{
    public function __construct(
        private readonly MailerInterface $mailer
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

        $this->sendConfirmation($order);
    }

    private function sendConfirmation(Order $order): void
    {
        // Lógica simplificada de envío
        echo sprintf(
            "[EMAIL] Enviando confirmación del pedido #%d a %s\n",
            $order->getId(),
            $order->getCustomerEmail()
        );

        // En producción:
        // $this->mailer->send(
        //     new OrderConfirmationEmail($order)
        // );
    }
}
