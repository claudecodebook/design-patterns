<?php

namespace DesignPatterns\Tests\Unit\Event;

use DesignPatterns\Event\Event;
use DesignPatterns\Event\EventDispatcher;
use DesignPatterns\Event\EventListenerInterface;
use DesignPatterns\Event\OrderCompletedEvent;
use DesignPatterns\Event\OrderCancelledEvent;
use DesignPatterns\Observer\Order;
use DesignPatterns\Observer\OrderItem;
use PHPUnit\Framework\TestCase;

/**
 * Test unitario para demostrar el patrón Event Dispatcher
 *
 * Este test ilustra los conceptos clave del Event Dispatcher moderno:
 * 1. Eventos tipados (clases en lugar de strings)
 * 2. Sistema de prioridades en listeners
 * 3. Stop propagation (detener la ejecución)
 * 4. Type safety y mejor testabilidad
 * 5. Múltiples listeners para el mismo evento
 */
class EventDispatcherTest extends TestCase
{
    private EventDispatcher $dispatcher;

    protected function setUp(): void
    {
        $this->dispatcher = new EventDispatcher();
    }

    /**
     * @test
     * Verifica que se puede registrar y ejecutar un listener
     */
    public function it_can_register_and_execute_a_listener(): void
    {
        // Arrange: Crear un listener spy
        $listener = $this->createListenerSpy();
        $event = $this->createOrderCompletedEvent();

        // Act: Registrar listener y despachar evento
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener);
        $this->dispatcher->dispatch($event);

        // Assert
        $this->assertTrue($listener->wasExecuted, 'El listener debería haber sido ejecutado');
        $this->assertSame($event, $listener->receivedEvent, 'El listener debería recibir el evento correcto');
    }

    /**
     * @test
     * Verifica que múltiples listeners se ejecutan para el mismo evento
     */
    public function it_executes_multiple_listeners_for_the_same_event(): void
    {
        // Arrange: Crear 3 listeners
        $listener1 = $this->createListenerSpy();
        $listener2 = $this->createListenerSpy();
        $listener3 = $this->createListenerSpy();

        $event = $this->createOrderCompletedEvent();

        // Act: Registrar los 3 listeners
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener1);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener2);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener3);

        $this->dispatcher->dispatch($event);

        // Assert: Los 3 listeners deberían ejecutarse
        $this->assertTrue($listener1->wasExecuted, 'Listener 1 debería ejecutarse');
        $this->assertTrue($listener2->wasExecuted, 'Listener 2 debería ejecutarse');
        $this->assertTrue($listener3->wasExecuted, 'Listener 3 debería ejecutarse');
    }

    /**
     * @test
     * Verifica que los listeners se ejecutan en orden de prioridad
     */
    public function it_executes_listeners_in_priority_order(): void
    {
        // Arrange: Crear un tracker de orden de ejecución
        $executionOrder = [];

        $lowPriorityListener = $this->createOrderTrackingListener('Low', $executionOrder);
        $highPriorityListener = $this->createOrderTrackingListener('High', $executionOrder);
        $mediumPriorityListener = $this->createOrderTrackingListener('Medium', $executionOrder);

        $event = $this->createOrderCompletedEvent();

        // Act: Registrar con prioridades diferentes (en orden aleatorio)
        $this->dispatcher->addListener(OrderCompletedEvent::class, $lowPriorityListener, priority: 10);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $highPriorityListener, priority: 100);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $mediumPriorityListener, priority: 50);

        $this->dispatcher->dispatch($event);

        // Assert: Deberían ejecutarse de mayor a menor prioridad
        $this->assertEquals(
            ['High', 'Medium', 'Low'],
            $executionOrder,
            'Los listeners deberían ejecutarse en orden de prioridad (100 > 50 > 10)'
        );
    }

    /**
     * @test
     * Verifica que un listener puede detener la propagación del evento
     */
    public function it_stops_propagation_when_listener_calls_stop(): void
    {
        // Arrange: Crear listeners
        $listener1 = $this->createListenerSpy();
        $stoppingListener = $this->createStoppingListener(); // Este listener detiene la propagación
        $listener3 = $this->createListenerSpy();

        $event = $this->createOrderCompletedEvent();

        // Act: Registrar listeners en orden (listener1, stopping, listener3)
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener1, priority: 100);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $stoppingListener, priority: 50);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener3, priority: 10);

        $this->dispatcher->dispatch($event);

        // Assert
        $this->assertTrue($listener1->wasExecuted, 'Listener 1 (mayor prioridad) debería ejecutarse');
        $this->assertTrue($stoppingListener->wasExecuted, 'Stopping listener debería ejecutarse');
        $this->assertFalse($listener3->wasExecuted, 'Listener 3 NO debería ejecutarse porque se detuvo la propagación');
        $this->assertTrue($event->isPropagationStopped(), 'El evento debería estar marcado como detenido');
    }

    /**
     * @test
     * Verifica que se puede usar addSubscriber con auto-registro
     */
    public function it_can_register_subscribers_automatically(): void
    {
        // Arrange: Crear un subscriber que maneja múltiples eventos
        $subscriber = $this->createMultiEventSubscriber();

        // Act: Registrar subscriber (se auto-registra para múltiples eventos)
        $this->dispatcher->addSubscriber($subscriber,50);

        // Despachar diferentes eventos
        $completedEvent = $this->createOrderCompletedEvent();
        $cancelledEvent = $this->createOrderCancelledEvent();

        $this->dispatcher->dispatch($completedEvent);
        $this->dispatcher->dispatch($cancelledEvent);

        // Assert: El subscriber debería manejar ambos eventos
        $this->assertEquals(2, $subscriber->handleCount, 'El subscriber debería manejar 2 eventos');
        $this->assertContains('OrderCompletedEvent', $subscriber->handledEvents);
        $this->assertContains('OrderCancelledEvent', $subscriber->handledEvents);
    }

    /**
     * @test
     * Verifica que hasListeners retorna correctamente
     */
    public function it_can_check_if_event_has_listeners(): void
    {
        // Arrange
        $listener = $this->createListenerSpy();

        // Assert: Inicialmente no hay listeners
        $this->assertFalse(
            $this->dispatcher->hasListeners(OrderCompletedEvent::class),
            'Inicialmente no debería haber listeners'
        );

        // Act: Registrar listener
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener);

        // Assert: Ahora sí hay listeners
        $this->assertTrue(
            $this->dispatcher->hasListeners(OrderCompletedEvent::class),
            'Después de registrar debería haber listeners'
        );

        // Assert: Otro evento no tiene listeners
        $this->assertFalse(
            $this->dispatcher->hasListeners(OrderCancelledEvent::class),
            'Otros eventos no deberían tener listeners'
        );
    }

    /**
     * @test
     * Verifica que getListenerCount retorna la cantidad correcta
     */
    public function it_counts_listeners_correctly(): void
    {
        // Arrange
        $listener1 = $this->createListenerSpy();
        $listener2 = $this->createListenerSpy();
        $listener3 = $this->createListenerSpy();

        // Assert: Inicialmente 0
        $this->assertEquals(
            0,
            $this->dispatcher->getListenerCount(OrderCompletedEvent::class),
            'Inicialmente debería haber 0 listeners'
        );

        // Act: Registrar listeners
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener1);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener2);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener3);

        // Assert: Ahora hay 3
        $this->assertEquals(
            3,
            $this->dispatcher->getListenerCount(OrderCompletedEvent::class),
            'Debería haber 3 listeners registrados'
        );
    }

    /**
     * @test
     * Verifica que los listeners de diferentes prioridades se cuentan correctamente
     */
    public function it_counts_listeners_across_different_priorities(): void
    {
        // Arrange
        $listener1 = $this->createListenerSpy();
        $listener2 = $this->createListenerSpy();
        $listener3 = $this->createListenerSpy();

        // Act: Registrar con diferentes prioridades
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener1, priority: 100);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener2, priority: 50);
        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener3, priority: 10);

        // Assert: Deberían contarse todos independientemente de la prioridad
        $this->assertEquals(
            3,
            $this->dispatcher->getListenerCount(OrderCompletedEvent::class),
            'Debería contar todos los listeners independientemente de la prioridad'
        );
    }

    /**
     * @test
     * Verifica que dispatch retorna el mismo evento
     */
    public function it_returns_the_same_event_after_dispatch(): void
    {
        // Arrange
        $listener = $this->createListenerSpy();
        $event = $this->createOrderCompletedEvent();

        $this->dispatcher->addListener(OrderCompletedEvent::class, $listener);

        // Act
        $returnedEvent = $this->dispatcher->dispatch($event);

        // Assert
        $this->assertSame($event, $returnedEvent, 'Debería retornar el mismo evento');
    }

    /**
     * @test
     * Verifica que dispatch funciona sin listeners registrados
     */
    public function it_works_without_registered_listeners(): void
    {
        // Arrange
        $event = $this->createOrderCompletedEvent();

        // Act & Assert: No debería lanzar excepciones
        $returnedEvent = $this->dispatcher->dispatch($event);

        $this->assertSame($event, $returnedEvent);
        $this->assertFalse($event->isPropagationStopped());
    }

    /**
     * @test
     * Verifica que eventos tipados proporcionan type safety
     */
    public function it_provides_type_safety_with_typed_events(): void
    {
        // Arrange: Crear un evento tipado
        $order = $this->createSampleOrder();
        $completedAt = new \DateTimeImmutable();

        // Act: Crear evento con propiedades tipadas
        $event = new OrderCompletedEvent($order, $completedAt);

        // Assert: Podemos acceder a las propiedades con type safety
        $this->assertInstanceOf(Order::class, $event->order);
        $this->assertInstanceOf(\DateTimeImmutable::class, $event->completedAt);
        $this->assertSame($order, $event->order);
        $this->assertSame($completedAt, $event->completedAt);
    }

    // ==================== HELPERS ====================

    /**
     * Crea un listener spy básico
     */
    private function createListenerSpy(): object
    {
        return new class implements EventListenerInterface {
            public bool $wasExecuted = false;
            public ?Event $receivedEvent = null;

            public function handle(Event $event): void
            {
                $this->wasExecuted = true;
                $this->receivedEvent = $event;
            }

            public static function getSubscribedEvents(): array
            {
                return [OrderCompletedEvent::class];
            }
        };
    }

    /**
     * Crea un listener que registra el orden de ejecución
     */
    private function createOrderTrackingListener(string $name, array &$executionOrder): object
    {
        return new class($name, $executionOrder) implements EventListenerInterface {
            public function __construct(
                private string $name,
                private array &$executionOrder
            ) {
            }

            public function handle(Event $event): void
            {
                $this->executionOrder[] = $this->name;
            }

            public static function getSubscribedEvents(): array
            {
                return [OrderCompletedEvent::class];
            }
        };
    }

    /**
     * Crea un listener que detiene la propagación
     */
    private function createStoppingListener(): object
    {
        return new class implements EventListenerInterface {
            public bool $wasExecuted = false;

            public function handle(Event $event): void
            {
                $this->wasExecuted = true;
                $event->stopPropagation();
            }

            public static function getSubscribedEvents(): array
            {
                return [OrderCompletedEvent::class];
            }
        };
    }

    /**
     * Crea un subscriber que maneja múltiples eventos
     */
    private function createMultiEventSubscriber(): object
    {
        return new class implements EventListenerInterface {
            public int $handleCount = 0;
            public array $handledEvents = [];

            public function handle(Event $event): void
            {
                $this->handleCount++;
                $eventName = class_basename($event::class);
                $this->handledEvents[] = $eventName;
            }

            public static function getSubscribedEvents(): array
            {
                return [
                    OrderCompletedEvent::class,
                    OrderCancelledEvent::class,
                ];
            }
        };
    }

    /**
     * Crea un evento OrderCompletedEvent de prueba
     */
    private function createOrderCompletedEvent(): OrderCompletedEvent
    {
        return new OrderCompletedEvent(
            $this->createSampleOrder(),
            new \DateTimeImmutable()
        );
    }

    /**
     * Crea un evento OrderCancelledEvent de prueba
     */
    private function createOrderCancelledEvent(): OrderCancelledEvent
    {
        return new OrderCancelledEvent(
            $this->createSampleOrder(),
            'Test cancellation',
            new \DateTimeImmutable()
        );
    }

    /**
     * Crea un pedido de muestra
     */
    private function createSampleOrder(): Order
    {
        $items = [
            new OrderItem(101, 'Test Product', 2, 50.00),
        ];

        return new Order(
            id: 12345,
            customerId: 5001,
            customerEmail: 'test@example.com',
            items: $items,
            total: 100.00
        );
    }
}

/**
 * Helper function para obtener el nombre de clase sin namespace
 */
function class_basename(string $class): string
{
    $parts = explode('\\', $class);
    return end($parts);
}
