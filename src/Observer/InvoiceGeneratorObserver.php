<?php

namespace DesignPatterns\Observer;

use SplObserver;

/**
 * Observer para generar facturas
 */
class InvoiceGeneratorObserver implements SplObserver
{
    public function __construct(
        private readonly InvoiceGenerator $invoiceGenerator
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

        $this->generateInvoice($order);
    }

    private function generateInvoice(Order $order): void
    {
        echo sprintf(
            "[INVOICE] Generando factura para el pedido #%d\n",
            $order->getId()
        );

        $invoice = $this->invoiceGenerator->generate($order);

        echo sprintf(
            "[INVOICE] Factura #%s generada correctamente\n",
            $invoice->getNumber()
        );
    }
}
