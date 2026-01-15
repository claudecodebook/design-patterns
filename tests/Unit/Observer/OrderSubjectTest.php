<?php

namespace DesignPatterns\Tests\Unit\Observer;

use DesignPatterns\Observer\Order;
use DesignPatterns\Observer\OrderItem;
use DesignPatterns\Observer\OrderSubject;
use PHPUnit\Framework\TestCase;
use SplObserver;
use SplSubject;

/**
 * Test unitario para demostrar el patrón Observer
 *
 * Este test ilustra los conceptos clave del patrón:
 * 1. Adjuntar/Desadjuntar observers
 * 2. Notificación automática de cambios
 * 3. Desacoplamiento entre Subject y Observers
 * 4. Múltiples observers reaccionando al mismo evento
 */
class OrderSubjectTest extends TestCase
{
    private OrderSubject $subject;

    protected function setUp(): void
    {
        $this->subject = new OrderSubject();
    }

    /**
     * @test
     * Verifica que un observer se puede adjuntar correctamente al subject
     */
    public function it_can_attach_an_observer(): void
    {
        // Arrange: Crear un observer spy para verificar si fue notificado
        $observer = $this->createObserverSpy();

        // Act: Adjuntar el observer al subject
        $this->subject->attach($observer);

        // Disparar una notificación
        $order = $this->createSampleOrder();
        $this->subject->setState($order, 'order.completed');

        // Assert: Verificar que el observer fue notificado
        $this->assertTrue($observer->wasNotified, 'El observer debería haber sido notificado');
        $this->assertSame($this->subject, $observer->receivedSubject, 'El observer debería recibir el subject correcto');
    }

    /**
     * @test
     * Verifica que múltiples observers pueden suscribirse y todos son notificados
     */
    public function it_notifies_all_attached_observers(): void
    {
        // Arrange: Crear 3 observers
        $observer1 = $this->createObserverSpy();
        $observer2 = $this->createObserverSpy();
        $observer3 = $this->createObserverSpy();

        // Act: Adjuntar los 3 observers
        $this->subject->attach($observer1);
        $this->subject->attach($observer2);
        $this->subject->attach($observer3);

        // Disparar el evento
        $order = $this->createSampleOrder();
        $this->subject->setState($order, 'order.completed');

        // Assert: Verificar que los 3 observers fueron notificados
        $this->assertTrue($observer1->wasNotified, 'Observer 1 debería ser notificado');
        $this->assertTrue($observer2->wasNotified, 'Observer 2 debería ser notificado');
        $this->assertTrue($observer3->wasNotified, 'Observer 3 debería ser notificado');

        // Verificar que cada uno recibió el mismo subject
        $this->assertSame($this->subject, $observer1->receivedSubject);
        $this->assertSame($this->subject, $observer2->receivedSubject);
        $this->assertSame($this->subject, $observer3->receivedSubject);
    }

    /**
     * @test
     * Verifica que un observer desadjuntado NO es notificado
     */
    public function it_does_not_notify_detached_observers(): void
    {
        // Arrange: Crear y adjuntar 2 observers
        $observer1 = $this->createObserverSpy();
        $observer2 = $this->createObserverSpy();

        $this->subject->attach($observer1);
        $this->subject->attach($observer2);

        // Act: Desadjuntar el primer observer
        $this->subject->detach($observer1);

        // Disparar el evento
        $order = $this->createSampleOrder();
        $this->subject->setState($order, 'order.completed');

        // Assert: Verificar que solo observer2 fue notificado
        $this->assertFalse($observer1->wasNotified, 'Observer 1 NO debería ser notificado después de ser desadjuntado');
        $this->assertTrue($observer2->wasNotified, 'Observer 2 SÍ debería ser notificado');
    }

    /**
     * @test
     * Verifica que el mismo observer no se adjunta dos veces
     */
    public function it_does_not_attach_the_same_observer_twice(): void
    {
        // Arrange: Crear un observer contador
        $observer = $this->createCountingObserver();

        // Act: Intentar adjuntar el mismo observer 3 veces
        $this->subject->attach($observer);
        $this->subject->attach($observer);
        $this->subject->attach($observer);

        // Disparar el evento
        $order = $this->createSampleOrder();
        $this->subject->setState($order, 'order.completed');

        // Assert: El observer debería ser notificado solo una vez
        $this->assertEquals(1, $observer->notificationCount, 'El observer solo debería ser notificado una vez aunque se adjunte múltiples veces');
    }

    /**
     * @test
     * Verifica que el observer puede acceder al estado del subject
     */
    public function it_allows_observers_to_access_subject_state(): void
    {
        // Arrange: Crear un observer que inspecciona el estado
        $observer = $this->createStateInspectorObserver();
        $this->subject->attach($observer);

        // Act: Establecer un pedido con datos específicos
        $order = $this->createSampleOrder();
        $eventName = 'order.completed';
        $this->subject->setState($order, $eventName);

        // Assert: Verificar que el observer pudo acceder al estado
        $this->assertSame($order, $observer->inspectedOrder, 'El observer debería poder acceder al pedido');
        $this->assertEquals($eventName, $observer->inspectedEvent, 'El observer debería poder acceder al nombre del evento');
        $this->assertEquals(12345, $observer->inspectedOrder->getId(), 'El observer debería poder acceder a los datos del pedido');
    }

    /**
     * @test
     * Verifica que diferentes eventos pueden disparar diferentes comportamientos
     */
    public function it_supports_different_event_types(): void
    {
        // Arrange: Crear un observer que cuenta eventos por tipo
        $observer = $this->createEventTypeCounterObserver();
        $this->subject->attach($observer);

        $order = $this->createSampleOrder();

        // Act: Disparar múltiples eventos diferentes
        $this->subject->setState($order, 'order.created');
        $this->subject->setState($order, 'order.completed');
        $this->subject->setState($order, 'order.completed');
        $this->subject->setState($order, 'order.shipped');

        // Assert: Verificar que cada evento se contó correctamente
        $this->assertEquals(1, $observer->eventCounts['order.created'] ?? 0, 'Evento created disparado 1 vez');
        $this->assertEquals(2, $observer->eventCounts['order.completed'] ?? 0, 'Evento completed disparado 2 veces');
        $this->assertEquals(1, $observer->eventCounts['order.shipped'] ?? 0, 'Evento shipped disparado 1 vez');
        $this->assertEquals(4, $observer->totalNotifications, 'Total de 4 notificaciones');
    }

    /**
     * @test
     * Verifica que los observers se ejecutan en el orden en que fueron adjuntados
     */
    public function it_notifies_observers_in_attachment_order(): void
    {
        // Arrange: Crear un tracker de orden de ejecución
        $executionOrder = [];

        $observer1 = $this->createOrderTrackingObserver('Observer1', $executionOrder);
        $observer2 = $this->createOrderTrackingObserver('Observer2', $executionOrder);
        $observer3 = $this->createOrderTrackingObserver('Observer3', $executionOrder);

        // Act: Adjuntar en orden específico
        $this->subject->attach($observer1);
        $this->subject->attach($observer2);
        $this->subject->attach($observer3);

        // Disparar evento
        $order = $this->createSampleOrder();
        $this->subject->setState($order, 'order.completed');

        // Assert: Verificar el orden de ejecución
        $this->assertEquals(['Observer1', 'Observer2', 'Observer3'], $executionOrder, 'Los observers deberían ejecutarse en el orden de adjunción');
    }

    /**
     * @test
     * Verifica que el subject funciona correctamente sin observers adjuntados
     */
    public function it_works_without_attached_observers(): void
    {
        // Arrange: Subject sin observers

        // Act & Assert: No debería lanzar excepciones
        $order = $this->createSampleOrder();
        $this->subject->setState($order, 'order.completed');

        // Verificar que el estado se estableció correctamente
        $this->assertSame($order, $this->subject->getOrder());
        $this->assertEquals('order.completed', $this->subject->getEvent());

        $this->assertTrue(true, 'El subject debería funcionar sin observers adjuntados');
    }

    /**
     * @test
     * Verifica que se pueden obtener el pedido y evento actuales del subject
     */
    public function it_exposes_current_order_and_event(): void
    {
        // Arrange
        $order = $this->createSampleOrder();
        $eventName = 'order.completed';

        // Act
        $this->subject->setState($order, $eventName);

        // Assert
        $this->assertSame($order, $this->subject->getOrder(), 'Debería retornar el pedido actual');
        $this->assertEquals($eventName, $this->subject->getEvent(), 'Debería retornar el evento actual');
    }

    /**
     * @test
     * Verifica el estado inicial del subject
     */
    public function it_has_null_initial_state(): void
    {
        // Assert
        $this->assertNull($this->subject->getOrder(), 'El pedido inicial debería ser null');
        $this->assertNull($this->subject->getEvent(), 'El evento inicial debería ser null');
    }

    // ==================== HELPERS ====================

    /**
     * Crea un observer spy básico para verificar notificaciones
     */
    private function createObserverSpy(): object
    {
        return new class implements SplObserver {
            public bool $wasNotified = false;
            public ?SplSubject $receivedSubject = null;

            public function update(SplSubject $subject): void
            {
                $this->wasNotified = true;
                $this->receivedSubject = $subject;
            }
        };
    }

    /**
     * Crea un observer que cuenta cuántas veces fue notificado
     */
    private function createCountingObserver(): object
    {
        return new class implements SplObserver {
            public int $notificationCount = 0;

            public function update(SplSubject $subject): void
            {
                $this->notificationCount++;
            }
        };
    }

    /**
     * Crea un observer que inspecciona el estado del subject
     */
    private function createStateInspectorObserver(): object
    {
        return new class implements SplObserver {
            public ?Order $inspectedOrder = null;
            public ?string $inspectedEvent = null;

            public function update(SplSubject $subject): void
            {
                assert($subject instanceof OrderSubject);
                $this->inspectedOrder = $subject->getOrder();
                $this->inspectedEvent = $subject->getEvent();
            }
        };
    }

    /**
     * Crea un observer que cuenta eventos por tipo
     */
    private function createEventTypeCounterObserver(): object
    {
        return new class implements SplObserver {
            public array $eventCounts = [];
            public int $totalNotifications = 0;

            public function update(SplSubject $subject): void
            {
                assert($subject instanceof OrderSubject);
                $event = $subject->getEvent();

                if ($event !== null) {
                    $this->eventCounts[$event] = ($this->eventCounts[$event] ?? 0) + 1;
                }

                $this->totalNotifications++;
            }
        };
    }

    /**
     * Crea un observer que registra el orden de ejecución
     */
    private function createOrderTrackingObserver(string $name, array &$executionOrder): object
    {
        return new class($name, $executionOrder) implements SplObserver {
            public function __construct(
                private string $name,
                private array &$executionOrder
            ) {
            }

            public function update(SplSubject $subject): void
            {
                $this->executionOrder[] = $this->name;
            }
        };
    }

    /**
     * Crea un pedido de muestra para testing
     */
    private function createSampleOrder(): Order
    {
        $items = [
            new OrderItem(
                productId: 101,
                productName: 'Producto Test',
                quantity: 2,
                price: 50.00
            ),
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
