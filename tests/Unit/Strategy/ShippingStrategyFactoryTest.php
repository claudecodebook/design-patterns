<?php

declare(strict_types=1);

namespace DesignPatterns\Tests\Unit\Strategy;

use DesignPatterns\Strategy\ExpressShippingStrategy;
use DesignPatterns\Strategy\InternationalShippingStrategy;
use DesignPatterns\Strategy\ShippingStrategyFactory;
use DesignPatterns\Strategy\StandardShippingStrategy;
use PHPUnit\Framework\TestCase;

class ShippingStrategyFactoryTest extends TestCase
{
    public function testCreateStandardStrategy(): void
    {
        $strategy = ShippingStrategyFactory::create('standard');

        $this->assertInstanceOf(StandardShippingStrategy::class, $strategy);
        $this->assertEquals('Envío Estándar', $strategy->getName());
    }

    public function testCreateExpressStrategy(): void
    {
        $strategy = ShippingStrategyFactory::create('express');

        $this->assertInstanceOf(ExpressShippingStrategy::class, $strategy);
        $this->assertEquals('Envío Express', $strategy->getName());
    }

    public function testCreateInternationalStrategy(): void
    {
        $strategy = ShippingStrategyFactory::create('international');

        $this->assertInstanceOf(InternationalShippingStrategy::class, $strategy);
        $this->assertEquals('Envío Internacional', $strategy->getName());
    }

    public function testCreateWithUppercaseType(): void
    {
        $strategy = ShippingStrategyFactory::create('STANDARD');

        $this->assertInstanceOf(StandardShippingStrategy::class, $strategy);
    }

    public function testCreateWithMixedCaseType(): void
    {
        $strategy = ShippingStrategyFactory::create('ExPrEsS');

        $this->assertInstanceOf(ExpressShippingStrategy::class, $strategy);
    }

    public function testCreateWithWhitespace(): void
    {
        $strategy = ShippingStrategyFactory::create('  standard  ');

        $this->assertInstanceOf(StandardShippingStrategy::class, $strategy);
    }

    public function testCreateWithCustomBaseRate(): void
    {
        $strategy = ShippingStrategyFactory::create('standard', 10.00);

        // Test that custom base rate is used
        $cost = $strategy->calculate(100.00, ['weight' => 2.0]);

        // 10.00 * 2.0 = 20.00
        $this->assertEquals(20.00, $cost);
    }

    public function testCreateWithDefaultBaseRate(): void
    {
        $strategy = ShippingStrategyFactory::create('standard');

        // Test that default base rate (5.00) is used
        $cost = $strategy->calculate(100.00, ['weight' => 2.0]);

        // 5.00 * 2.0 = 10.00
        $this->assertEquals(10.00, $cost);
    }

    public function testCreateThrowsExceptionForInvalidType(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown shipping strategy: invalid');

        ShippingStrategyFactory::create('invalid');
    }

    public function testCreateThrowsExceptionForEmptyType(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Unknown shipping strategy: ');

        ShippingStrategyFactory::create('');
    }

    public function testGetAvailableStrategiesReturnsAllTypes(): void
    {
        $strategies = ShippingStrategyFactory::getAvailableStrategies();

        $this->assertIsArray($strategies);
        $this->assertCount(3, $strategies);
        $this->assertContains('standard', $strategies);
        $this->assertContains('express', $strategies);
        $this->assertContains('international', $strategies);
    }

    public function testGetAvailableStrategiesReturnsArrayKeys(): void
    {
        $strategies = ShippingStrategyFactory::getAvailableStrategies();

        // Verify these are valid keys that can be used with create()
        foreach ($strategies as $strategyType) {
            $strategy = ShippingStrategyFactory::create($strategyType);
            $this->assertNotNull($strategy);
        }
    }

    public function testFactoryCreatesIndependentInstances(): void
    {
        $strategy1 = ShippingStrategyFactory::create('standard');
        $strategy2 = ShippingStrategyFactory::create('standard');

        $this->assertNotSame($strategy1, $strategy2);
        $this->assertEquals($strategy1::class, $strategy2::class);
    }

    public function testAllAvailableStrategiesCanBeCreated(): void
    {
        $availableTypes = ShippingStrategyFactory::getAvailableStrategies();

        foreach ($availableTypes as $type) {
            $strategy = ShippingStrategyFactory::create($type);

            $this->assertNotEmpty($strategy->getName());
        }
    }

    public function testCreateExpressWithCustomBaseRate(): void
    {
        $strategy = ShippingStrategyFactory::create('express', 10.00);

        // ExpressShippingStrategy: (baseRate * weight * 1.5) + 10
        $cost = $strategy->calculate(100.00, ['weight' => 2.0]);

        // (10.00 * 2.0 * 1.5) + 10 = 30 + 10 = 40.00
        $this->assertEquals(40.00, $cost);
    }

    public function testCreateInternationalWithCustomBaseRate(): void
    {
        $strategy = ShippingStrategyFactory::create('international', 10.00);

        // InternationalShippingStrategy: (baseRate * weight * 2.0) + zoneFee
        $cost = $strategy->calculate(100.00, ['weight' => 2.0, 'zone' => 'EU']);

        // (10.00 * 2.0 * 2.0) + 15.00 = 40 + 15 = 55.00
        $this->assertEquals(55.00, $cost);
    }
}
