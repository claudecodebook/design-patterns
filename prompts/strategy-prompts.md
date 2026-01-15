# Prompts para Strategy Pattern

## Prompt inicial básico
```
Necesito implementar el patrón Strategy para un sistema de cálculo de 
precios de envío. Tengo tres estrategias:
- Envío estándar: precio base
- Envío express: precio base * 1.5 + tarifa fija
- Envío internacional: precio base * 2 + tarifa por zona

Usa PHP 8.2 con tipos estrictos, interfaces y docblocks completos.
```

## Prompt de refinamiento - Factory
```
El código anterior está bien, pero necesito:

1. Agregar un factory method para crear estrategias basadas en strings
2. Implementar un sistema de descuentos que se aplique después del cálculo
3. Añadir logging de cada cálculo realizado

Mantén la estructura actual y agrega estas funcionalidades.
```

## Prompt de refinamiento - Testing
```
Genera tests PHPUnit para las estrategias de envío anteriores.
Incluye tests para:
- Cálculos correctos para cada estrategia
- Validación de disponibilidad
- Manejo de opciones inválidas
- Factory method

Usa PHPUnit 10 con tipos estrictos y mocks apropiados.
```

## Prompt para optimización
```
Revisa el código de las estrategias de envío y sugiere optimizaciones para:
1. Reducir duplicación de código
2. Mejorar performance en cálculos masivos
3. Hacer el código más mantenible
4. Agregar caching de resultados

Mantén la claridad del código existente.
```

## Prompt para documentación
```
Genera una documentación completa para el sistema de estrategias de envío que incluya:
1. Diagrama de clases en formato Mermaid
2. Guía de uso con ejemplos prácticos
3. Casos de uso comunes
4. Cómo extender con nuevas estrategias

Formato Markdown profesional.
```

## Tips para mejores prompts

### ✅ Buenos prompts
- Son específicos sobre requisitos técnicos (PHP version, standards)
- Incluyen contexto del dominio del negocio
- Especifican patrones de código deseados
- Mencionan necesidades de testing

### ❌ Prompts a evitar
- Demasiado genéricos ("implementa strategy pattern")
- Sin contexto técnico específico
- Sin mencionar requisitos de calidad
- Pedir todo de una vez sin iterar