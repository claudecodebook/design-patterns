<?php

namespace DesignPatterns\Event;

/**
 * Interfaz para listeners de eventos
 */
interface EventListenerInterface
{
    /**
     * Maneja el evento
     *
     * @param Event $event
     * @return void
     */
    public function handle(Event $event): void;

    /**
     * Retorna los eventos que este listener soporta
     *
     * @return array<class-string<Event>>
     */
    public static function getSubscribedEvents(): array;
}
