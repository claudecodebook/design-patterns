<?php

declare(strict_types=1);

namespace DesignPatterns\Tests\Unit\Strategy;

use DesignPatterns\Strategy\PremiumMemberDiscount;
use DesignPatterns\Strategy\VolumeDiscount;
use PHPUnit\Framework\TestCase;

class DiscountsTest extends TestCase
{
    // Tests for PremiumMemberDiscount

    public function testPremiumMemberDiscountAppliesWhenPremium(): void
    {
        $discount = new PremiumMemberDiscount();
        $originalCost = 100.00;
        $context = ['is_premium' => true];

        $finalCost = $discount->apply($originalCost, $context);

        // 15% discount: 100 * 0.85 = 85
        $this->assertEquals(85.00, $finalCost);
    }

    public function testPremiumMemberDiscountDoesNotApplyWhenNotPremium(): void
    {
        $discount = new PremiumMemberDiscount();
        $originalCost = 100.00;
        $context = ['is_premium' => false];

        $finalCost = $discount->apply($originalCost, $context);

        $this->assertEquals(100.00, $finalCost);
    }

    public function testPremiumMemberDiscountDoesNotApplyWhenContextMissing(): void
    {
        $discount = new PremiumMemberDiscount();
        $originalCost = 100.00;
        $context = [];

        $finalCost = $discount->apply($originalCost, $context);

        $this->assertEquals(100.00, $finalCost);
    }

    public function testPremiumMemberDiscountIsApplicableWhenPremium(): void
    {
        $discount = new PremiumMemberDiscount();

        $this->assertTrue($discount->isApplicable(['is_premium' => true]));
    }

    public function testPremiumMemberDiscountIsNotApplicableWhenNotPremium(): void
    {
        $discount = new PremiumMemberDiscount();

        $this->assertFalse($discount->isApplicable(['is_premium' => false]));
        $this->assertFalse($discount->isApplicable([]));
    }

    public function testPremiumMemberDiscountDescription(): void
    {
        $discount = new PremiumMemberDiscount();

        $description = $discount->getDescription();

        $this->assertEquals('15% descuento para miembros premium', $description);
    }

    public function testPremiumMemberDiscountWithCustomPercentage(): void
    {
        $discount = new PremiumMemberDiscount(0.25); // 25% discount
        $originalCost = 100.00;
        $context = ['is_premium' => true];

        $finalCost = $discount->apply($originalCost, $context);

        // 25% discount: 100 * 0.75 = 75
        $this->assertEquals(75.00, $finalCost);
    }

    // Tests for VolumeDiscount

    public function testVolumeDiscountAppliesWhenThresholdMet(): void
    {
        $discount = new VolumeDiscount();
        $originalCost = 50.00;
        $context = ['order_total' => 250.00]; // Above default threshold of 200

        $finalCost = $discount->apply($originalCost, $context);

        // 20% discount: 50 * 0.80 = 40
        $this->assertEquals(40.00, $finalCost);
    }

    public function testVolumeDiscountDoesNotApplyWhenBelowThreshold(): void
    {
        $discount = new VolumeDiscount();
        $originalCost = 50.00;
        $context = ['order_total' => 150.00]; // Below threshold of 200

        $finalCost = $discount->apply($originalCost, $context);

        $this->assertEquals(50.00, $finalCost);
    }

    public function testVolumeDiscountAppliesAtExactThreshold(): void
    {
        $discount = new VolumeDiscount();
        $originalCost = 50.00;
        $context = ['order_total' => 200.00]; // Exactly at threshold

        $finalCost = $discount->apply($originalCost, $context);

        // 20% discount: 50 * 0.80 = 40
        $this->assertEquals(40.00, $finalCost);
    }

    public function testVolumeDiscountDoesNotApplyWhenContextMissing(): void
    {
        $discount = new VolumeDiscount();
        $originalCost = 50.00;
        $context = [];

        $finalCost = $discount->apply($originalCost, $context);

        $this->assertEquals(50.00, $finalCost);
    }

    public function testVolumeDiscountIsApplicableWhenThresholdMet(): void
    {
        $discount = new VolumeDiscount();

        $this->assertTrue($discount->isApplicable(['order_total' => 200.00]));
        $this->assertTrue($discount->isApplicable(['order_total' => 300.00]));
    }

    public function testVolumeDiscountIsNotApplicableWhenBelowThreshold(): void
    {
        $discount = new VolumeDiscount();

        $this->assertFalse($discount->isApplicable(['order_total' => 199.99]));
        $this->assertFalse($discount->isApplicable(['order_total' => 0.00]));
        $this->assertFalse($discount->isApplicable([]));
    }

    public function testVolumeDiscountDescription(): void
    {
        $discount = new VolumeDiscount();

        $description = $discount->getDescription();

        $this->assertEquals('20% descuento en envío para compras superiores a €200.00', $description);
    }

    public function testVolumeDiscountWithCustomThresholdAndPercentage(): void
    {
        $discount = new VolumeDiscount(100.00, 0.10); // 10% discount for orders > 100
        $originalCost = 50.00;
        $context = ['order_total' => 150.00];

        $finalCost = $discount->apply($originalCost, $context);

        // 10% discount: 50 * 0.90 = 45
        $this->assertEquals(45.00, $finalCost);
    }

    public function testVolumeDiscountCustomThresholdDescription(): void
    {
        $discount = new VolumeDiscount(100.00, 0.10);

        $description = $discount->getDescription();

        $this->assertEquals('10% descuento en envío para compras superiores a €100.00', $description);
    }
}
