<?php

namespace DesignPatterns\Strategy;

/**
* Descuento por volumen de compra
*/
class VolumeDiscount implements ShippingDiscountInterface
{
    public function __construct(
        private readonly float $threshold = 200.00,
        private readonly float $discountPercentage = 0.20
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
        $orderTotal = $context['order_total'] ?? 0.0;
        return $orderTotal >= $this->threshold;
    }

    public function getDescription(): string
    {
        return sprintf(
            '%d%% descuento en envío para compras superiores a €%.2f',
            (int)($this->discountPercentage * 100),
            $this->threshold
        );
    }
}
