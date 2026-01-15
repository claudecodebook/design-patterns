<?php

namespace DesignPatterns\Event;

/**
 * Despachador de eventos
 */
class EventDispatcher
{
    /**
     * @var array<class-string<Event>, array<int, array<EventListenerInterface>>>
     */
    private array $listeners = [];

    /**
     * Registra un listener para un evento
     *
     * @param class-string<Event> $eventClass
     * @param EventListenerInterface $listener
     * @param int $priority Mayor prioridad se ejecuta primero
     * @return self
     */
    public function addListener(
        string $eventClass,
        EventListenerInterface $listener,
        int $priority = 0
    ): self {
        if (!isset($this->listeners[$eventClass])) {
            $this->listeners[$eventClass] = [];
        }

        if (!isset($this->listeners[$eventClass][$priority])) {
            $this->listeners[$eventClass][$priority] = [];
        }

        $this->listeners[$eventClass][$priority][] = $listener;

        // Reordenar por prioridad (mayor primero)
        krsort($this->listeners[$eventClass]);

        return $this;
    }

    /**
     * Registra un subscriber (listener que se auto-registra)
     *
     * @param EventListenerInterface $subscriber
     * @param int $defaultPriority
     * @return self
     */
    public function addSubscriber(
        EventListenerInterface $subscriber,
        int $defaultPriority = 0
    ): self {
        foreach ($subscriber::getSubscribedEvents() as $eventClass) {
            $this->addListener($eventClass, $subscriber, $defaultPriority);
        }

        return $this;
    }

    /**
     * Despacha un evento a todos sus listeners
     *
     * @param Event $event
     * @return Event El mismo evento (posiblemente modificado)
     */
    public function dispatch(Event $event): Event
    {
        $eventClass = $event::class;

        if (!isset($this->listeners[$eventClass])) {
            return $event;
        }

        foreach ($this->listeners[$eventClass] as $priorityListeners) {
            foreach ($priorityListeners as $listener) {
                if ($event->isPropagationStopped()) {
                    break 2;
                }

                $listener->handle($event);
            }
        }

        return $event;
    }

    /**
     * Verifica si hay listeners para un evento
     *
     * @param class-string<Event> $eventClass
     * @return bool
     */
    public function hasListeners(string $eventClass): bool
    {
        return isset($this->listeners[$eventClass]) &&
            !empty($this->listeners[$eventClass]);
    }

    /**
     * Obtiene el número de listeners para un evento
     *
     * @param class-string<Event> $eventClass
     * @return int
     */
    public function getListenerCount(string $eventClass): int
    {
        if (!isset($this->listeners[$eventClass])) {
            return 0;
        }

        return array_sum(array_map(
            fn(array $listeners) => count($listeners),
            $this->listeners[$eventClass]
        ));
    }
}