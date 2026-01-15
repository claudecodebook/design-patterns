<?php

namespace DesignPatterns\Strategy;

/**
 * Factory para crear estrategias de envío
 */
class ShippingStrategyFactory
{
    /**
     * @var array<string, class-string<ShippingStrategyInterface>>
     */
    private const STRATEGY_MAP = [
        'standard' => StandardShippingStrategy::class,
        'express' => ExpressShippingStrategy::class,
        'international' => InternationalShippingStrategy::class,
    ];

    /**
     * Crea una estrategia basada en un identificador
     *
     * @param string $type Tipo de estrategia (standard, express, international)
     * @param float $baseRate Tarifa base opcional
     * @return ShippingStrategyInterface
     * @throws \InvalidArgumentException Si el tipo no existe
     */
    public static function create(string $type, float $baseRate = 5.00): ShippingStrategyInterface
    {
        $normalizedType = strtolower(trim($type));

        if (!isset(self::STRATEGY_MAP[$normalizedType])) {
            throw new \InvalidArgumentException(
                sprintf('Unknown shipping strategy: %s', $type)
            );
        }

        $className = self::STRATEGY_MAP[$normalizedType];
        return new $className($baseRate);
    }

    /**
     * Obtiene la lista de estrategias disponibles
     *
     * @return array<string>
     */
    public static function getAvailableStrategies(): array
    {
        return array_keys(self::STRATEGY_MAP);
    }
}