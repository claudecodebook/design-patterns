# Observer Pattern: Sistema de Eventos de Pedidos

## 🎯 Problema a resolver

Cuando se completa un pedido en un e-commerce, necesitamos ejecutar múltiples acciones:
- Enviar email de confirmación al cliente
- Actualizar el inventario de productos
- Generar la factura del pedido
- Notificar al sistema de envíos
- Registrar el evento en analytics

Actualmente estas acciones están acopladas directamente en el código de procesamiento de pedidos, dificultando el mantenimiento y la extensibilidad.

## 💡 Solución con Observer Pattern

El patrón Observer permite que múltiples objetos (observers) se suscriban a eventos de un objeto (subject) y sean notificados automáticamente cuando ocurre un cambio, sin acoplamiento directo entre ellos.

## 📝 Prompt usado con Claude Code
```
Implementa el patrón Observer para un sistema de pedidos en e-commerce usando 
las interfaces nativas de PHP (SplSubject/SplObserver).

Cuando se completa un pedido, deben ejecutarse estas acciones:
- Enviar email de confirmación
- Actualizar inventario
- Generar factura
- Notificar al sistema de envíos
- Registrar en analytics

Usa PHP 8.2 con tipos estrictos y dependency injection para los observers.
```

## 🏗️ Estructura de archivos
```
src/Observer/
├── OrderSubject.php                    # Subject que notifica cambios
├── EmailConfirmationObserver.php       # Observer para emails
├── InventoryUpdateObserver.php         # Observer para inventario
├── InvoiceGeneratorObserver.php        # Observer para facturas
├── ShippingNotificationObserver.php    # Observer para envíos
└── AnalyticsObserver.php               # Observer para analytics
```

## 🔍 Código clave

Ver implementación completa en:
- [OrderSubject.php](../src/Observer/OrderSubject.php)
- [EmailConfirmationObserver.php](../src/Observer/EmailConfirmationObserver.php)
- [InventoryUpdateObserver.php](../src/Observer/InventoryUpdateObserver.php)

## 🧪 Testing
```bash
# Todos los tests de observer
vendor/bin/phpunit tests/Unit/Observer/

# Test específico
vendor/bin/phpunit tests/Unit/Observer/OrderSubjectTest.php
```

## 📊 Ejemplo de uso
```php
use App\Observer\OrderSubject;
use App\Observer\EmailConfirmationObserver;
use App\Observer\InventoryUpdateObserver;

$orderSubject = new OrderSubject();

// Adjuntar observers
$orderSubject->attach(new EmailConfirmationObserver($mailer));
$orderSubject->attach(new InventoryUpdateObserver($inventoryService));
$orderSubject->attach(new InvoiceGeneratorObserver($invoiceGenerator));

// Cuando se completa un pedido
$order = $orderRepository->find(12345);
$orderSubject->setState($order, 'order.completed');
// Esto automáticamente notifica a todos los observers
```

Ver ejemplo completo en [examples/03-observer-usage.php](../examples/03-observer-usage.php)

## 🎓 Lecciones aprendidas

1. **Desacoplamiento**: Los observers no conocen la existencia de otros observers
2. **Extensibilidad**: Fácil añadir nuevos observers sin modificar el subject
3. **Orden de ejecución**: Los observers se ejecutan en el orden en que fueron adjuntados
4. **Manejo de errores**: Un observer que falla no debe afectar a los demás

## 🔄 Evolución con Claude Code

1. **Primera iteración**: Implementación básica con SplObserver/SplSubject
2. **Segunda iteración**: Añadir contexto (tipo de evento) al subject
3. **Tercera iteración**: Implementar sistema moderno con Event Dispatcher
4. **Cuarta iteración**: Añadir prioridades y propagación controlada

## 📚 Referencias

- [Observer Pattern - Refactoring Guru](https://refactoring.guru/design-patterns/observer)
- [PHP SplObserver](https://www.php.net/manual/en/class.splobserver.php)
- [PHP SplSubject](https://www.php.net/manual/en/class.splsubject.php)