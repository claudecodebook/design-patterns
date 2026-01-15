<?php

namespace DesignPatterns\Observer;

/**
 * Servicio para gestionar inventario - Versión simplificada para demostración
 *
 * En producción, esto interactuaría con la base de datos
 */
class InventoryService
{
    /**
     * Reduce el stock de un producto
     *
     * @param int $productId
     * @param int $quantity
     * @return void
     */
    public function decreaseStock(int $productId, int $quantity): void
    {
        echo "[INVENTORY SERVICE] Reduciendo stock del producto #{$productId} en {$quantity} unidades\n";
        echo "[INVENTORY SERVICE] ✓ Stock actualizado correctamente\n";
    }

    /**
     * Incrementa el stock de un producto
     *
     * @param int $productId
     * @param int $quantity
     * @return void
     */
    public function increaseStock(int $productId, int $quantity): void
    {
        echo "[INVENTORY SERVICE] Incrementando stock del producto #{$productId} en {$quantity} unidades\n";
        echo "[INVENTORY SERVICE] ✓ Stock actualizado correctamente\n";
    }

    /**
     * Obtiene el stock actual de un producto
     *
     * @param int $productId
     * @return int
     */
    public function getStock(int $productId): int
    {
        // En producción, consultaría la base de datos
        echo "[INVENTORY SERVICE] Consultando stock del producto #{$productId}\n";
        return 100; // Stock simulado
    }
}
