# Strategy Pattern: Sistema de Cálculo de Envíos

## 🎯 Problema a resolver

Necesitamos calcular costos de envío con diferentes estrategias:
- Envío estándar
- Envío express
- Envío internacional

Cada estrategia tiene su propia lógica de cálculo y validación.

## 💡 Solución con Strategy Pattern

El patrón Strategy permite definir una familia de algoritmos,
encapsularlos y hacerlos intercambiables.

## 📝 Prompt usado con Claude Code
```
Necesito implementar el patrón Strategy para un sistema de cálculo de 
precios de envío. Tengo tres estrategias:
- Envío estándar: precio base
- Envío express: precio base * 1.5 + tarifa fija
- Envío internacional: precio base * 2 + tarifa por zona

Usa PHP 8.2 con tipos estrictos, interfaces y docblocks completos.
```

## 🏗️ Estructura de archivos
```
src/Strategy/
├── ShippingStrategyInterface.php      # Interfaz del patrón
├── StandardShippingStrategy.php       # Implementación estándar
├── ExpressShippingStrategy.php        # Implementación express
├── InternationalShippingStrategy.php  # Implementación internacional
├── ShippingCalculator.php             # Contexto del patrón
└── ShippingStrategyFactory.php        # Factory para estrategias
```

## 🔍 Código clave

Ver implementación completa en:
- [ShippingStrategyInterface.php](../src/Strategy/ShippingStrategyInterface.php)
- [ShippingCalculator.php](../src/Strategy/ShippingCalculator.php)

## 🧪 Testing
```bash
vendor/bin/phpunit tests/Unit/Strategy/
```

## 📊 Ejemplo de uso
```php
use App\Strategy\ShippingCalculator;
use App\Strategy\ExpressShippingStrategy;

$calculator = new ShippingCalculator();
$calculator->setStrategy(new ExpressShippingStrategy());

$cost = $calculator->calculate(100.00, [
    'weight' => 2.5,
    'country' => 'ES'
]);
```

Ver ejemplo completo en [examples/01-strategy-usage.php](../examples/01-strategy-usage.php)

## 🎓 Lecciones aprendidas

1. **Separación de responsabilidades**: Cada estrategia encapsula su lógica
2. **Extensibilidad**: Fácil añadir nuevas estrategias
3. **Testabilidad**: Cada estrategia se puede testear aisladamente
4. **Dependency Injection**: Compatible con DI containers

## 🔄 Evolución con Claude Code

1. **Primera iteración**: Implementación básica del patrón
2. **Segunda iteración**: Añadir Factory pattern
3. **Tercera iteración**: Sistema de descuentos con Decorator
4. **Cuarta iteración**: Logging y monitoring

## 📚 Referencias

- [Strategy Pattern - Refactoring Guru](https://refactoring.guru/design-patterns/strategy)
- [PHP: The Right Way - Patterns](https://phptherightway.com/)