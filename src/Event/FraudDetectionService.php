<?php

namespace DesignPatterns\Event;

use DesignPatterns\Observer\Order;

/**
 * Servicio para detectar fraudes - Versión simplificada para demostración
 *
 * En producción, esto usaría ML, reglas de negocio complejas, APIs externas, etc.
 */
class FraudDetectionService
{
    /**
     * Verifica si un pedido es sospechoso
     *
     * @param Order $order
     * @return bool
     */
    public function isSuspicious(Order $order): bool
    {
        echo "[FRAUD SERVICE] Analizando pedido #{$order->getId()}...\n";
        echo "[FRAUD SERVICE] Cliente: {$order->getCustomerEmail()}\n";
        echo "[FRAUD SERVICE] Total: \${$order->getTotal()}\n";
        echo "[FRAUD SERVICE] Items: " . count($order->getItems()) . "\n";

        // Reglas simples de detección de fraude (para demostración)
        $isSuspicious = false;

        // Regla 1: Pedidos de más de $5000 son sospechosos
        if ($order->getTotal() > 5000) {
            echo "[FRAUD SERVICE] ⚠️  Monto sospechoso (> \$5000)\n";
            $isSuspicious = true;
        }

        // Regla 2: Más de 10 items es sospechoso
        if (count($order->getItems()) > 10) {
            echo "[FRAUD SERVICE] ⚠️  Cantidad de items sospechosa (> 10)\n";
            $isSuspicious = true;
        }

        // Regla 3: Emails sospechosos
        if (
            str_contains($order->getCustomerEmail(), 'fraud') ||
            str_contains($order->getCustomerEmail(), 'fake')
        ) {
            echo "[FRAUD SERVICE] ⚠️  Email sospechoso detectado\n";
            $isSuspicious = true;
        }

        if ($isSuspicious) {
            echo "[FRAUD SERVICE] 🚨 PEDIDO MARCADO COMO SOSPECHOSO\n";
        } else {
            echo "[FRAUD SERVICE] ✓ Pedido verificado correctamente\n";
        }

        return $isSuspicious;
    }

    /**
     * Marca un pedido como fraudulento
     *
     * @param Order $order
     * @return void
     */
    public function markAsFraud(Order $order): void
    {
        echo "[FRAUD SERVICE] Marcando pedido #{$order->getId()} como FRAUDE\n";
        echo "[FRAUD SERVICE] ✓ Pedido bloqueado y reportado\n";
    }

    /**
     * Obtiene el score de riesgo de un pedido (0-100)
     *
     * @param Order $order
     * @return int
     */
    public function getRiskScore(Order $order): int
    {
        $score = 0;

        if ($order->getTotal() > 5000) {
            $score += 40;
        }

        if (count($order->getItems()) > 10) {
            $score += 30;
        }

        if (
            str_contains($order->getCustomerEmail(), 'fraud') ||
            str_contains($order->getCustomerEmail(), 'fake')
        ) {
            $score += 50;
        }

        echo "[FRAUD SERVICE] Score de riesgo: {$score}/100\n";

        return min($score, 100);
    }
}
