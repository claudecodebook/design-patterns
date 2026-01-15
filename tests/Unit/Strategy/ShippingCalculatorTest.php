<?php

declare(strict_types=1);

namespace DesignPatterns\Tests\Unit\Strategy;

use DesignPatterns\Strategy\EnhancedShippingCalculator;
use DesignPatterns\Strategy\PremiumMemberDiscount;
use DesignPatterns\Strategy\StandardShippingStrategy;
use DesignPatterns\Strategy\VolumeDiscount;
use PHPUnit\Framework\TestCase;

class ShippingCalculatorTest extends TestCase
{
    public function testSetStrategyReturnsCalculator(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $strategy = new StandardShippingStrategy();

        $result = $calculator->setStrategy($strategy);

        $this->assertSame($calculator, $result);
    }

    public function testCalculateWithoutStrategyThrowsException(): void
    {
        $calculator = new EnhancedShippingCalculator();

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('No shipping strategy set');

        $calculator->calculateWithDiscounts(100.00);
    }

    public function testCalculateWithDiscountsReturnsBaseCost(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $strategy = new StandardShippingStrategy();
        $calculator->setStrategy($strategy);

        $result = $calculator->calculateWithDiscounts(100.00, ['weight' => 2.0]);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('base_cost', $result);
        $this->assertArrayHasKey('discounts_applied', $result);
        $this->assertArrayHasKey('final_cost', $result);

        // StandardShippingStrategy: 5.00 * 2.0 = 10.00
        $this->assertEquals(10.00, $result['base_cost']);
        $this->assertEquals(10.00, $result['final_cost']);
        $this->assertEmpty($result['discounts_applied']);
    }

    public function testAddDiscountReturnsCalculator(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $discount = new PremiumMemberDiscount();

        $result = $calculator->addDiscount($discount);

        $this->assertSame($calculator, $result);
    }

    public function testCalculateWithSingleApplicableDiscount(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());
        $calculator->addDiscount(new PremiumMemberDiscount());

        $result = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 2.0,
            'is_premium' => true
        ]);

        // Base cost: 5.00 * 2.0 = 10.00
        // Premium discount: 10.00 * 0.85 = 8.50
        $this->assertEquals(10.00, $result['base_cost']);
        $this->assertEquals(8.50, $result['final_cost']);
        $this->assertCount(1, $result['discounts_applied']);
        $this->assertEquals('15% descuento para miembros premium', $result['discounts_applied'][0]['description']);
        $this->assertEquals(1.50, $result['discounts_applied'][0]['amount_saved']);
    }

    public function testCalculateWithSingleNonApplicableDiscount(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());
        $calculator->addDiscount(new PremiumMemberDiscount());

        $result = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 2.0,
            'is_premium' => false
        ]);

        // No discount applied
        $this->assertEquals(10.00, $result['base_cost']);
        $this->assertEquals(10.00, $result['final_cost']);
        $this->assertEmpty($result['discounts_applied']);
    }

    public function testCalculateWithMultipleApplicableDiscounts(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());
        $calculator->addDiscount(new PremiumMemberDiscount()); // 15% off
        $calculator->addDiscount(new VolumeDiscount()); // 20% off for orders > 200

        $result = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 2.0,
            'is_premium' => true,
            'order_total' => 250.00
        ]);

        // Base cost: 5.00 * 2.0 = 10.00
        // First discount (Premium): 10.00 * 0.85 = 8.50
        // Second discount (Volume): 8.50 * 0.80 = 6.80
        $this->assertEquals(10.00, $result['base_cost']);
        $this->assertEqualsWithDelta(6.80, $result['final_cost'], 0.0001);
        $this->assertCount(2, $result['discounts_applied']);

        // Check first discount
        $this->assertEquals('15% descuento para miembros premium', $result['discounts_applied'][0]['description']);
        $this->assertEquals(1.50, $result['discounts_applied'][0]['amount_saved']);

        // Check second discount
        $this->assertEquals('20% descuento en envío para compras superiores a €200.00', $result['discounts_applied'][1]['description']);
        $this->assertEqualsWithDelta(1.70, $result['discounts_applied'][1]['amount_saved'], 0.0001);
    }

    public function testCalculateWithMixedApplicableDiscounts(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());
        $calculator->addDiscount(new PremiumMemberDiscount()); // Will not apply
        $calculator->addDiscount(new VolumeDiscount()); // Will apply

        $result = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 2.0,
            'is_premium' => false,
            'order_total' => 250.00
        ]);

        // Base cost: 5.00 * 2.0 = 10.00
        // Only volume discount applies: 10.00 * 0.80 = 8.00
        $this->assertEquals(10.00, $result['base_cost']);
        $this->assertEquals(8.00, $result['final_cost']);
        $this->assertCount(1, $result['discounts_applied']);
        $this->assertEquals('20% descuento en envío para compras superiores a €200.00', $result['discounts_applied'][0]['description']);
    }

    public function testClearDiscountsRemovesAllDiscounts(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());
        $calculator->addDiscount(new PremiumMemberDiscount());
        $calculator->addDiscount(new VolumeDiscount());

        $calculator->clearDiscounts();

        $result = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 2.0,
            'is_premium' => true,
            'order_total' => 250.00
        ]);

        // No discounts applied after clearing
        $this->assertEquals(10.00, $result['base_cost']);
        $this->assertEquals(10.00, $result['final_cost']);
        $this->assertEmpty($result['discounts_applied']);
    }

    public function testClearDiscountsReturnsCalculator(): void
    {
        $calculator = new EnhancedShippingCalculator();

        $result = $calculator->clearDiscounts();

        $this->assertSame($calculator, $result);
    }

    public function testFluentInterface(): void
    {
        $calculator = new EnhancedShippingCalculator();

        $result = $calculator
            ->setStrategy(new StandardShippingStrategy())
            ->addDiscount(new PremiumMemberDiscount())
            ->addDiscount(new VolumeDiscount());

        $this->assertInstanceOf(EnhancedShippingCalculator::class, $result);
    }

    public function testCalculateWithZeroWeight(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());

        $result = $calculator->calculateWithDiscounts(100.00, ['weight' => 0]);

        // StandardShippingStrategy: 5.00 * 0 = 0.00
        $this->assertEquals(0.00, $result['base_cost']);
        $this->assertEquals(0.00, $result['final_cost']);
    }

    public function testCalculateWithDefaultWeight(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());

        $result = $calculator->calculateWithDiscounts(100.00, []);

        // StandardShippingStrategy: 5.00 * 1.0 (default) = 5.00
        $this->assertEquals(5.00, $result['base_cost']);
        $this->assertEquals(5.00, $result['final_cost']);
    }

    public function testCalculatePreservesDiscountsForMultipleCalculations(): void
    {
        $calculator = new EnhancedShippingCalculator();
        $calculator->setStrategy(new StandardShippingStrategy());
        $calculator->addDiscount(new PremiumMemberDiscount());

        // First calculation
        $result1 = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 2.0,
            'is_premium' => true
        ]);

        // Second calculation - discount should still be there
        $result2 = $calculator->calculateWithDiscounts(100.00, [
            'weight' => 3.0,
            'is_premium' => true
        ]);

        // Both should have discount applied
        $this->assertCount(1, $result1['discounts_applied']);
        $this->assertCount(1, $result2['discounts_applied']);
        $this->assertEquals(8.50, $result1['final_cost']); // (5 * 2) * 0.85
        $this->assertEquals(12.75, $result2['final_cost']); // (5 * 3) * 0.85
    }

    public function testChangeStrategyBetweenCalculations(): void
    {
        $calculator = new EnhancedShippingCalculator();

        $calculator->setStrategy(new StandardShippingStrategy());
        $result1 = $calculator->calculateWithDiscounts(100.00, ['weight' => 2.0]);

        $calculator->setStrategy(new StandardShippingStrategy(10.00)); // Different base rate
        $result2 = $calculator->calculateWithDiscounts(100.00, ['weight' => 2.0]);

        $this->assertEquals(10.00, $result1['base_cost']); // 5 * 2
        $this->assertEquals(20.00, $result2['base_cost']); // 10 * 2
    }
}
