<?php

namespace DesignPatterns\Observer;

/**
 * Servicio para gestionar envíos - Versión simplificada para demostración
 *
 * En producción, esto interactuaría con APIs de empresas de transporte
 */
class ShippingService
{
    /**
     * Crea una orden de envío para un pedido
     *
     * @param Order $order
     * @return string Número de seguimiento
     */
    public function createShipment(Order $order): string
    {
        $trackingNumber = sprintf('SHIP-%d-%s', $order->getId(), strtoupper(substr(md5(uniqid()), 0, 8)));

        echo "[SHIPPING SERVICE] Creando orden de envío para pedido #{$order->getId()}\n";
        echo "[SHIPPING SERVICE] Cliente: {$order->getCustomerEmail()}\n";
        echo "[SHIPPING SERVICE] Items: " . count($order->getItems()) . "\n";
        echo "[SHIPPING SERVICE] Número de seguimiento: {$trackingNumber}\n";
        echo "[SHIPPING SERVICE] ✓ Orden de envío creada correctamente\n";

        return $trackingNumber;
    }

    /**
     * Obtiene el estado de un envío
     *
     * @param string $trackingNumber
     * @return string
     */
    public function getShipmentStatus(string $trackingNumber): string
    {
        echo "[SHIPPING SERVICE] Consultando estado del envío {$trackingNumber}\n";
        echo "[SHIPPING SERVICE] Estado: En preparación\n";

        return 'En preparación';
    }

    /**
     * Cancela una orden de envío
     *
     * @param string $trackingNumber
     * @return void
     */
    public function cancelShipment(string $trackingNumber): void
    {
        echo "[SHIPPING SERVICE] Cancelando envío {$trackingNumber}\n";
        echo "[SHIPPING SERVICE] ✓ Envío cancelado correctamente\n";
    }
}
