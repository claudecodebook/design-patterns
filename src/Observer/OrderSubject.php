<?php

namespace DesignPatterns\Observer;

use SplObserver;
use SplSubject;

/**
 * Subject del patrón Observer para pedidos
 */
class OrderSubject implements SplSubject
{
    /** @var array<SplObserver> */
    private array $observers = [];

    private ?Order $order = null;
    private ?string $event = null;

    /**
     * Adjunta un observer
     *
     * @param SplObserver $observer
     * @return void
     */
    public function attach(SplObserver $observer): void
    {
        $hash = spl_object_hash($observer);

        if (!isset($this->observers[$hash])) {
            $this->observers[$hash] = $observer;
        }
    }

    /**
     * Desadjunta un observer
     *
     * @param SplObserver $observer
     * @return void
     */
    public function detach(SplObserver $observer): void
    {
        $hash = spl_object_hash($observer);
        unset($this->observers[$hash]);
    }

    /**
     * Notifica a todos los observers
     *
     * @return void
     */
    public function notify(): void
    {
        foreach ($this->observers as $observer) {
            $observer->update($this);
        }
    }

    /**
     * Establece el pedido y evento actual
     *
     * @param Order $order
     * @param string $event
     * @return void
     */
    public function setState(Order $order, string $event): void
    {
        $this->order = $order;
        $this->event = $event;
        $this->notify();
    }

    /**
     * Obtiene el pedido actual
     *
     * @return Order|null
     */
    public function getOrder(): ?Order
    {
        return $this->order;
    }

    /**
     * Obtiene el evento actual
     *
     * @return string|null
     */
    public function getEvent(): ?string
    {
        return $this->event;
    }
}
