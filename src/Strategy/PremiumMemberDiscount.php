<?php

namespace DesignPatterns\Strategy;

/**
 * Descuento para clientes premium
 */
class PremiumMemberDiscount implements ShippingDiscountInterface
{
    public function __construct(
        private readonly float $discountPercentage = 0.15
    ) {
    }

    public function apply(float $shippingCost, array $context = []): float
    {
        if (!$this->isApplicable($context)) {
            return $shippingCost;
        }

        return $shippingCost * (1 - $this->discountPercentage);
    }

    public function isApplicable(array $context): bool
    {
        return ($context['is_premium'] ?? false) === true;
    }

    public function getDescription(): string
    {
        return sprintf(
            '%d%% descuento para miembros premium',
            (int)($this->discountPercentage * 100)
        );
    }
}
