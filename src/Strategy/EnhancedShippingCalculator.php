<?php

namespace DesignPatterns\Strategy;

use _PHPStan_b22655c3f\Psr\Log\LoggerInterface;
use _PHPStan_b22655c3f\Psr\Log\NullLogger;

/**
* Calculadora mejorada con logging y descuentos
*/
class EnhancedShippingCalculator
{
    private ?ShippingStrategyInterface $strategy = null;

    /** @var array<ShippingDiscountInterface> */
    private array $discounts = [];

    public function __construct(
        private readonly LoggerInterface|NullLogger $logger = new NullLogger()
    ) {
    }

    public function setStrategy(ShippingStrategyInterface $strategy): self
    {
        $this->strategy = $strategy;
        $this->logger->info('Shipping strategy set', [
            'strategy' => $strategy->getName()
        ]);

        return $this;
    }

    /**
     * Añade un descuento a aplicar
     *
     * @param ShippingDiscountInterface $discount
     * @return self
     */
    public function addDiscount(ShippingDiscountInterface $discount): self
    {
        $this->discounts[] = $discount;
        $this->logger->debug('Discount added', [
            'description' => $discount->getDescription()
        ]);

        return $this;
    }

    /**
     * Calcula el costo final con descuentos aplicados
     *
     * @param float $basePrice
     * @param array<string, mixed> $options
     * @return array{base_cost: float, discounts_applied: array, final_cost: float}
     */
    public function calculateWithDiscounts(float $basePrice, array $options = []): array
    {
        if ($this->strategy === null) {
            throw new \RuntimeException('No shipping strategy set');
        }

        // Cálculo base
        $baseCost = $this->strategy->calculate($basePrice, $options);
        $finalCost = $baseCost;
        $appliedDiscounts = [];

        // Aplicar descuentos
        foreach ($this->discounts as $discount) {
            if ($discount->isApplicable($options)) {
                $beforeDiscount = $finalCost;
                $finalCost = $discount->apply($finalCost, $options);
                $saved = $beforeDiscount - $finalCost;

                $appliedDiscounts[] = [
                    'description' => $discount->getDescription(),
                    'amount_saved' => $saved
                ];

                $this->logger->info('Discount applied', [
                    'description' => $discount->getDescription(),
                    'before' => $beforeDiscount,
                    'after' => $finalCost,
                    'saved' => $saved
                ]);
            }
        }

        $result = [
            'base_cost' => $baseCost,
            'discounts_applied' => $appliedDiscounts,
            'final_cost' => $finalCost
        ];

        $this->logger->info('Shipping calculation completed', [
            'strategy' => $this->strategy->getName(),
            'base_price' => $basePrice,
            'result' => $result
        ]);

        return $result;
    }

    /**
     * Limpia todos los descuentos configurados
     *
     * @return self
     */
    public function clearDiscounts(): self
    {
        $this->discounts = [];
        return $this;
    }
}
