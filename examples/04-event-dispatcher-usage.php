<?php

use DesignPatterns\Event\EventDispatcher;
use DesignPatterns\Event\FraudDetectionService;
use DesignPatterns\Event\Listeners\EmailConfirmationListener;
use DesignPatterns\Event\Listeners\FraudDetectionListener;
use DesignPatterns\Event\Listeners\InventoryUpdateListener;
use DesignPatterns\Event\OrderCancelledEvent;
use DesignPatterns\Event\OrderCompletedEvent;
use DesignPatterns\Observer\ConsoleMailer;
use DesignPatterns\Observer\InventoryService;
use DesignPatterns\Observer\OrderRepository;

require __DIR__ . '/../vendor/autoload.php';

echo "=================================================================\n";
echo "   DEMOSTRACION DEL PATRON EVENT DISPATCHER\n";
echo "   Sistema Moderno de Eventos con Prioridades\n";
echo "=================================================================\n\n";

// 1. Instanciar servicios
echo ">>> Inicializando servicios...\n\n";
$mailer = new ConsoleMailer();
$inventoryService = new InventoryService();
$fraudService = new FraudDetectionService();
$orderRepository = new OrderRepository();

echo "[OK] Servicios inicializados\n\n";

// 2. Crear el Event Dispatcher
echo ">>> Creando EventDispatcher...\n\n";
$dispatcher = new EventDispatcher();

// 3. Registrar listeners con prioridades
// Nota: Mayor prioridad se ejecuta primero
echo ">>> Registrando listeners con prioridades...\n\n";

// FraudDetection tiene la mayor prioridad (100) porque debe ejecutarse primero
// Si detecta fraude, puede detener la propagacion y evitar que se procesen otros listeners
$dispatcher->addSubscriber(
    new FraudDetectionListener($fraudService),
    100
);
echo "  [OK] FraudDetectionListener registrado (prioridad: 100)\n";

// EmailConfirmation tiene prioridad media (50)
$dispatcher->addSubscriber(
    new EmailConfirmationListener($mailer),
    50
);
echo "  [OK] EmailConfirmationListener registrado (prioridad: 50)\n";

// InventoryUpdate tiene la menor prioridad (10)
$dispatcher->addSubscriber(
    new InventoryUpdateListener($inventoryService),
    10
);
echo "  [OK] InventoryUpdateListener registrado (prioridad: 10)\n\n";

echo "[OK] Listeners registrados correctamente\n";
echo "  Total de listeners: " . $dispatcher->getListenerCount(OrderCompletedEvent::class) . "\n\n";

// =================================================================
// CASO 1: Pedido normal (sin fraude)
// =================================================================
echo "=================================================================\n";
echo ">>> CASO 1: Procesando pedido NORMAL\n";
echo "=================================================================\n\n";

$normalOrder = $orderRepository->find(12345);
echo "Pedido: #{$normalOrder->getId()}\n";
echo "Cliente: {$normalOrder->getCustomerEmail()}\n";
echo "Total: \${$normalOrder->getTotal()}\n\n";

echo ">>> Despachando evento OrderCompletedEvent...\n\n";
$normalEvent = new OrderCompletedEvent($normalOrder, new DateTimeImmutable());
$dispatcher->dispatch($normalEvent);

if ($normalEvent->isPropagationStopped()) {
    echo "\n[WARNING] PROPAGACION DETENIDA - Pedido sospechoso\n";
} else {
    echo "\n[OK] EVENTO PROCESADO COMPLETAMENTE\n";
    echo "  Todos los listeners se ejecutaron correctamente\n";
}

echo "\n";

// =================================================================
// CASO 2: Pedido sospechoso (con fraude)
// =================================================================
echo "=================================================================\n";
echo ">>> CASO 2: Procesando pedido SOSPECHOSO\n";
echo "=================================================================\n\n";

// Crear un pedido con caracteristicas sospechosas
use DesignPatterns\Observer\Order;
use DesignPatterns\Observer\OrderItem;

$suspiciousItems = [
    new OrderItem(201, 'iPhone 15 Pro Max', 5, 1200.00),
    new OrderItem(202, 'MacBook Pro M3', 3, 2500.00),
    new OrderItem(203, 'iPad Pro', 4, 1000.00),
];

$suspiciousOrder = new Order(
    id: 99999,
    customerId: 8888,
    customerEmail: 'fraud@suspicious.com', // Email sospechoso
    items: $suspiciousItems,
    total: 15500.00 // Monto muy alto
);

echo "Pedido: #{$suspiciousOrder->getId()}\n";
echo "Cliente: {$suspiciousOrder->getCustomerEmail()}\n";
echo "Total: \${$suspiciousOrder->getTotal()}\n";
echo "Items: " . count($suspiciousOrder->getItems()) . "\n\n";

echo ">>> Despachando evento OrderCompletedEvent...\n\n";
$fraudEvent = new OrderCompletedEvent($suspiciousOrder, new DateTimeImmutable());
$dispatcher->dispatch($fraudEvent);

if ($fraudEvent->isPropagationStopped()) {
    echo "\n[ALERT] PROPAGACION DETENIDA - Pedido sospechoso detectado\n";
    echo "  Los listeners de menor prioridad NO se ejecutaron\n";
    echo "  Esto evita procesar un pedido fraudulento\n";
} else {
    echo "\n[OK] EVENTO PROCESADO COMPLETAMENTE\n";
}

echo "\n";

// =================================================================
// CASO 3: Pedido cancelado
// =================================================================
echo "=================================================================\n";
echo ">>> CASO 3: Procesando pedido CANCELADO\n";
echo "=================================================================\n\n";

$cancelledOrder = $orderRepository->find(54321);
echo "Pedido: #{$cancelledOrder->getId()}\n";
echo "Motivo: Cliente solicito cancelacion\n\n";

echo ">>> Despachando evento OrderCancelledEvent...\n\n";
$cancelledEvent = new OrderCancelledEvent(
    $cancelledOrder,
    'Cliente solicito cancelacion',
    new DateTimeImmutable()
);

$dispatcher->dispatch($cancelledEvent);

// Este evento no tiene listeners registrados
if (!$dispatcher->hasListeners(OrderCancelledEvent::class)) {
    echo "[INFO] No hay listeners registrados para OrderCancelledEvent\n";
}

echo "\n";

// =================================================================
// RESUMEN
// =================================================================
echo "=================================================================\n";
echo "[OK] DEMOSTRACION COMPLETADA\n";
echo "=================================================================\n\n";

echo "[CONCEPTOS] Conceptos demostrados:\n\n";
echo "1. [OK] Event Dispatcher con clases de eventos tipadas\n";
echo "2. [OK] Sistema de prioridades (100 > 50 > 10)\n";
echo "3. [OK] Stop propagation (FraudDetection puede detener el flujo)\n";
echo "4. [OK] Desacoplamiento (listeners no se conocen entre si)\n";
echo "5. [OK] Type safety (cada evento es una clase con propiedades)\n";
echo "6. [OK] Multiples eventos (OrderCompleted, OrderCancelled)\n\n";

echo "[VENTAJAS] Ventajas sobre Observer clasico:\n\n";
echo "  * Eventos tipados (no strings genericos)\n";
echo "  * Control de orden con prioridades\n";
echo "  * Capacidad de detener propagacion\n";
echo "  * Mejor testabilidad\n";
echo "  * Type hints mas claros\n\n";

echo "=================================================================\n";
