<?php

namespace DesignPatterns\Observer;

/**
 * Servicio para generar facturas - Versión simplificada para demostración
 *
 * En producción, esto generaría PDFs, guardaría en base de datos, etc.
 */
class InvoiceGenerator
{
    /**
     * Genera una factura para un pedido
     *
     * @param Order $order
     * @return Invoice
     */
    public function generate(Order $order): Invoice
    {
        // Generar número de factura único
        $invoiceNumber = sprintf('INV-%d-%s', $order->getId(), date('Ymd-His'));

        echo "[INVOICE GENERATOR] Generando factura {$invoiceNumber}\n";
        echo "[INVOICE GENERATOR] Pedido: #{$order->getId()}\n";
        echo "[INVOICE GENERATOR] Total: \${$order->getTotal()}\n";
        echo "[INVOICE GENERATOR] Items: " . count($order->getItems()) . "\n";

        // Crear la factura
        $invoice = new Invoice(
            number: $invoiceNumber,
            orderId: $order->getId(),
            total: $order->getTotal(),
            createdAt: new \DateTimeImmutable()
        );

        echo "[INVOICE GENERATOR] ✓ Factura generada correctamente\n";

        return $invoice;
    }

    /**
     * Genera un PDF de la factura
     *
     * @param Invoice $invoice
     * @return string
     */
    public function generatePdf(Invoice $invoice): string
    {
        echo "[INVOICE GENERATOR] Generando PDF para factura {$invoice->getNumber()}\n";
        echo "[INVOICE GENERATOR] ✓ PDF generado en /invoices/{$invoice->getNumber()}.pdf\n";

        return "/invoices/{$invoice->getNumber()}.pdf";
    }
}
