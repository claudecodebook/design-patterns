<?php

use DesignPatterns\Observer\AnalyticsObserver;
use DesignPatterns\Observer\AnalyticsService;
use DesignPatterns\Observer\ConsoleMailer;
use DesignPatterns\Observer\EmailConfirmationObserver;
use DesignPatterns\Observer\InventoryService;
use DesignPatterns\Observer\InventoryUpdateObserver;
use DesignPatterns\Observer\InvoiceGenerator;
use DesignPatterns\Observer\InvoiceGeneratorObserver;
use DesignPatterns\Observer\OrderRepository;
use DesignPatterns\Observer\OrderSubject;
use DesignPatterns\Observer\ShippingNotificationObserver;
use DesignPatterns\Observer\ShippingService;

require __DIR__ . '/../vendor/autoload.php';

echo "=================================================\n";
echo "   DEMOSTRACIÓN DEL PATRÓN OBSERVER\n";
echo "   Sistema de Gestión de Pedidos E-Commerce\n";
echo "=================================================\n\n";

// 1. Instanciar todos los servicios (sin base de datos, solo logs)
echo ">>> Inicializando servicios...\n\n";

$mailer = new ConsoleMailer();
$inventoryService = new InventoryService();
$invoiceGenerator = new InvoiceGenerator();
$shippingService = new ShippingService();
$analyticsService = new AnalyticsService();
$orderRepository = new OrderRepository();

echo "✓ Todos los servicios inicializados\n\n";

// 2. Crear el Subject del patrón Observer
echo ">>> Creando OrderSubject...\n\n";
$orderSubject = new OrderSubject();

// 3. Adjuntar observers (cada uno se suscribe al Subject)
echo ">>> Adjuntando observers al Subject...\n\n";
$orderSubject->attach(new EmailConfirmationObserver($mailer));
$orderSubject->attach(new InventoryUpdateObserver($inventoryService));
$orderSubject->attach(new InvoiceGeneratorObserver($invoiceGenerator));
$orderSubject->attach(new ShippingNotificationObserver($shippingService));
$orderSubject->attach(new AnalyticsObserver($analyticsService));

echo "✓ 5 observers adjuntados correctamente\n\n";

// 4. Simular la búsqueda de un pedido (sin base de datos)
echo ">>> Buscando pedido en el repositorio...\n\n";
$order = $orderRepository->find(12345);

echo "\n>>> Detalles del pedido:\n";
echo "  - ID: #{$order->getId()}\n";
echo "  - Cliente: {$order->getCustomerEmail()}\n";
echo "  - Items: " . count($order->getItems()) . "\n";
echo "  - Total: \${$order->getTotal()}\n\n";

// 5. Disparar el evento 'order.completed'
// Esto notificará automáticamente a TODOS los observers adjuntados
echo "=================================================\n";
echo ">>> EVENTO: Pedido completado\n";
echo ">>> Notificando a todos los observers...\n";
echo "=================================================\n\n";

$orderSubject->setState($order, 'order.completed');

// Los observers se ejecutan automáticamente en el orden en que fueron adjuntados:
// 1. EmailConfirmationObserver → Envía email de confirmación
// 2. InventoryUpdateObserver → Actualiza el inventario
// 3. InvoiceGeneratorObserver → Genera la factura
// 4. ShippingNotificationObserver → Crea la orden de envío
// 5. AnalyticsObserver → Registra el evento en analytics

echo "\n=================================================\n";
echo "✓ PATRÓN OBSERVER COMPLETADO\n";
echo "  Todos los observers fueron notificados\n";
echo "  y ejecutaron sus acciones correctamente\n";
echo "=================================================\n";
