<?php

namespace DesignPatterns\Strategy;

/**
 * Interfaz para descuentos aplicables al envío
 */
interface ShippingDiscountInterface
{
    /**
     * Aplica el descuento al costo de envío
     *
     * @param float $shippingCost Costo original
     * @param array<string, mixed> $context Contexto adicional
     * @return float Costo con descuento aplicado
     */
    public function apply(float $shippingCost, array $context = []): float;

    /**
     * Verifica si el descuento es aplicable
     *
     * @param array<string, mixed> $context
     * @return bool
     */
    public function isApplicable(array $context): bool;

    /**
     * Obtiene descripción del descuento
     *
     * @return string
     */
    public function getDescription(): string;
}
