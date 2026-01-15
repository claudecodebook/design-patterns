<?php

declare(strict_types=1);

namespace DesignPatterns\Event;

/**
 * Clase base para eventos
 */
abstract class Event
{
    private bool $propagationStopped = false;

    /**
     * Detiene la propagación del evento
     *
     * @return void
     */
    public function stopPropagation(): void
    {
        $this->propagationStopped = true;
    }

    /**
     * Verifica si la propagación fue detenida
     *
     * @return bool
     */
    public function isPropagationStopped(): bool
    {
        return $this->propagationStopped;
    }
}
