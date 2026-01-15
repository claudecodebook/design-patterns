<?php

use DesignPatterns\Strategy\EnhancedShippingCalculator;
use DesignPatterns\Strategy\PremiumMemberDiscount;
use DesignPatterns\Strategy\ShippingStrategyFactory;
use DesignPatterns\Strategy\VolumeDiscount;

require __DIR__ . '/../vendor/autoload.php';


// Ejemplo de uso completo
$calculator = new EnhancedShippingCalculator();

// Configurar estrategia usando el factory
$strategy = ShippingStrategyFactory::create('express');
$calculator->setStrategy($strategy);

// Agregar descuentos
$calculator
    ->addDiscount(new VolumeDiscount())
    ->addDiscount(new PremiumMemberDiscount());

// Calcular con descuentos
$result = $calculator->calculateWithDiscounts(100.00, [
    'weight' => 2.5,
    'country' => 'ES',
    'order_total' => 250.00,
    'is_premium' => true
]);

echo "Costo base: €" . number_format($result['base_cost'], 2) . "\n";
echo "Descuentos aplicados:\n";
foreach ($result['discounts_applied'] as $discount) {
    echo "  - {$discount['description']}: -€" .
        number_format($discount['amount_saved'], 2) . "\n";
}
echo "Costo final: €" . number_format($result['final_cost'], 2) . "\n";
