# Event Dispatcher: Manejo Moderno de Eventos

## 🎯 Problema a resolver

El patrón Observer clásico con SplObserver tiene limitaciones:
- No hay control sobre el orden de ejecución de observers
- Difícil detener la propagación de eventos
- Los observers reciben el subject completo, no eventos específicos
- No hay type hints claros para eventos específicos
- Complicado testear y mockear

Necesitamos un sistema de eventos más robusto y moderno para manejar eventos de pedidos, pagos y notificaciones.

## 💡 Solución con Event Dispatcher

Un Event Dispatcher moderno (estilo Symfony) usa clases de eventos inmutables, listeners con prioridades, y propagación controlable. Proporciona mejor type safety, testabilidad y control del flujo.

## 📝 Prompt usado con Claude Code
```
Implementa un EventDispatcher moderno para el sistema de pedidos que:

1. Use clases de eventos inmutables (no strings)
2. Soporte prioridades en los listeners (mayor prioridad primero)
3. Permita detener la propagación de eventos
4. Sea fácil de testear y type-safe

Eventos necesarios: OrderCompletedEvent, OrderCancelledEvent
Listeners: EmailConfirmation, InventoryUpdate, FraudDetection

Usa PHP 8.2 con readonly properties y tipos estrictos.
```

## 🏗️ Estructura de archivos
```
src/Event/
├── Event.php                           # Clase base abstracta
├── EventDispatcher.php                 # Despachador de eventos
├── EventListenerInterface.php          # Interfaz para listeners
├── OrderCompletedEvent.php             # Evento específico
├── OrderCancelledEvent.php             # Evento específico
└── Listeners/
    ├── EmailConfirmationListener.php   # Listener de emails
    ├── InventoryUpdateListener.php     # Listener de inventario
    └── FraudDetectionListener.php      # Listener de fraude
```

## 🔍 Código clave

Ver implementación completa en:
- [Event.php](../src/Event/Event.php)
- [EventDispatcher.php](../src/Event/EventDispatcher.php)
- [EventListenerInterface.php](../src/Event/EventListenerInterface.php)
- [OrderCompletedEvent.php](../src/Event/OrderCompletedEvent.php)
- [Listeners/](../src/Event/Listeners/)

## 🧪 Testing
```bash
# Todos los tests de event dispatcher
vendor/bin/phpunit tests/Unit/Event/

# Test específico
vendor/bin/phpunit tests/Unit/Event/EventDispatcherTest.php
```

## 📊 Ejemplo de uso

```php
use DesignPatterns\Event\EventDispatcher;
use DesignPatterns\Event\OrderCompletedEvent;
use DesignPatterns\Event\Listeners\EmailConfirmationListener;
use DesignPatterns\Event\Listeners\FraudDetectionListener;

$dispatcher = new EventDispatcher();

// Registrar listeners con prioridades
$dispatcher->addSubscriber(new FraudDetectionListener($fraudService), priority: 100);
$dispatcher->addSubscriber(new EmailConfirmationListener($mailer), priority: 50);
$dispatcher->addSubscriber(new InventoryUpdateListener($inventoryService), priority: 10);

// Despachar evento
$order = $orderRepository->find(12345);
$event = new OrderCompletedEvent($order, new \DateTimeImmutable());

$dispatcher->dispatch($event);

// Verificar si fue detenido
if ($event->isPropagationStopped()) {
    echo "El procesamiento fue detenido (posible fraude detectado)";
}
```

Ver ejemplo completo en [examples/04-event-dispatcher-usage.php](../examples/04-event-dispatcher-usage.php)

## 🎓 Lecciones aprendidas

1. **Type Safety**: Cada evento es una clase con propiedades tipadas
2. **Prioridades**: Control explícito del orden de ejecución
3. **Stop Propagation**: Un listener puede detener el procesamiento
4. **Inmutabilidad**: Los eventos son readonly, no pueden ser modificados
5. **Testabilidad**: Fácil mockear eventos y verificar comportamiento

## 🔄 Comparación: Observer vs Event Dispatcher

| Característica | Observer (SplObserver) | Event Dispatcher |
|----------------|------------------------|------------------|
| Type Safety | ❌ Débil | ✅ Fuerte |
| Prioridades | ❌ No | ✅ Sí |
| Stop Propagation | ❌ No | ✅ Sí |
| Eventos tipados | ❌ No | ✅ Sí |
| Testabilidad | ⚠️ Media | ✅ Alta |
| Complejidad | ✅ Simple | ⚠️ Media |

## 🔄 Evolución con Claude Code

1. **Primera iteración**: Estructura básica con Event y EventDispatcher
2. **Segunda iteración**: Sistema de prioridades en listeners
3. **Tercera iteración**: Stop propagation y manejo de errores
4. **Cuarta iteración**: Auto-registro de listeners (subscribers)
5. **Quinta iteración**: Metrics y logging de eventos

## 📚 Referencias

- [Symfony EventDispatcher](https://symfony.com/doc/current/components/event_dispatcher.html)
- [PSR-14: Event Dispatcher](https://www.php-fig.org/psr/psr-14/)
- [Event-Driven Architecture](https://martinfowler.com/articles/201701-event-driven.html)