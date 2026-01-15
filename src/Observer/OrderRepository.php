<?php

namespace DesignPatterns\Observer;

/**
 * Repositorio para gestionar pedidos - Versión simplificada para demostración
 *
 * En producción, esto interactuaría con la base de datos usando Doctrine, Eloquent, etc.
 */
class OrderRepository
{
    /**
     * Busca un pedido por su ID
     *
     * @param int $id
     * @return Order|null
     */
    public function find(int $id): ?Order
    {
        echo "[ORDER REPOSITORY] Buscando pedido #{$id}\n";

        // En producción, esto consultaría la base de datos
        // Por ahora, creamos un pedido de ejemplo

        $items = [
            new OrderItem(
                productId: 101,
                productName: 'Laptop Dell XPS 15',
                quantity: 1,
                price: 1299.99
            ),
            new OrderItem(
                productId: 102,
                productName: 'Mouse Logitech MX Master 3',
                quantity: 2,
                price: 99.99
            ),
            new OrderItem(
                productId: 103,
                productName: 'Teclado Mecánico Keychron K2',
                quantity: 1,
                price: 89.99
            ),
        ];

        $order = new Order(
            id: $id,
            customerId: 5001,
            customerEmail: 'cliente@example.com',
            items: $items,
            total: 1589.96
        );

        echo "[ORDER REPOSITORY] ✓ Pedido encontrado\n";

        return $order;
    }

    /**
     * Guarda un pedido
     *
     * @param Order $order
     * @return void
     */
    public function save(Order $order): void
    {
        echo "[ORDER REPOSITORY] Guardando pedido #{$order->getId()}\n";
        echo "[ORDER REPOSITORY] ✓ Pedido guardado correctamente\n";
    }

    /**
     * Busca todos los pedidos de un cliente
     *
     * @param int $customerId
     * @return array<Order>
     */
    public function findByCustomer(int $customerId): array
    {
        echo "[ORDER REPOSITORY] Buscando pedidos del cliente #{$customerId}\n";
        echo "[ORDER REPOSITORY] ✓ Se encontraron 3 pedidos\n";

        return [];
    }
}
