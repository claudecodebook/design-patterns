# Prompts para Observer Pattern

## Prompt inicial básico
```
Implementa el patrón Observer para un sistema de pedidos en e-commerce usando 
las interfaces nativas de PHP (SplSubject/SplObserver).

Cuando se completa un pedido, deben ejecutarse estas acciones:
- Enviar email de confirmación
- Actualizar inventario
- Generar factura
- Notificar al sistema de envíos
- Registrar en analytics

Usa PHP 8.2 con tipos estrictos y dependency injection para los observers.
```

## Prompt de refinamiento - Manejo de eventos múltiples
```
El código anterior funciona bien para un solo evento (order.completed), 
pero necesito:

1. Soportar múltiples eventos: order.completed, order.cancelled, order.refunded
2. Cada observer debe poder decidir a qué eventos responde
3. Pasar información del evento al observer (no solo el pedido)
4. Añadir logging de qué observers se ejecutaron

Mantén la compatibilidad con SplObserver pero mejora la flexibilidad.
```

## Prompt de refinamiento - Testing
```
Genera tests PHPUnit para el sistema de observers.
Incluye tests para:
- Attach y detach de observers funcionan correctamente
- Los observers reciben notificaciones cuando cambia el estado
- Múltiples observers se ejecutan todos
- Un observer puede ser adjuntado solo una vez
- El orden de ejecución es el esperado

Usa PHPUnit 10 con mocks apropiados para los servicios inyectados.
```

## Prompt para manejo de errores
```
Mejora el sistema de observers para manejar errores robustamente:

1. Si un observer lanza una excepción, no debe detener a los demás
2. Registrar errores pero continuar la ejecución
3. Opción de "critical observers" que sí detengan todo si fallan
4. Recolectar todos los errores y reportarlos al final

Mantén la estructura actual y añade estas funcionalidades.
```

## Prompt para Event Dispatcher moderno
```
El patrón Observer con SplObserver funciona, pero necesito una versión más 
moderna estilo Symfony EventDispatcher con:

1. Clases de eventos inmutables en lugar de strings
2. Listeners con prioridades (mayor prioridad se ejecuta primero)
3. Capacidad de detener la propagación de eventos
4. Mejor testabilidad y type hints

Usa PHP 8.2 con tipos estrictos y readonly properties.
Crea: Event base class, EventDispatcher, EventListenerInterface
```

## Prompt para async observers
```
Algunos observers (como envío de emails) podrían ejecutarse de forma asíncrona 
para no bloquear el proceso principal.

Diseña una extensión del sistema actual que:
1. Permita marcar observers como async
2. Use un sistema de colas simple (no frameworks externos)
3. Los observers sync se ejecuten inmediatamente
4. Los observers async se encolen para ejecución posterior
5. Mantenga compatibilidad con observers existentes

PHP 8.2, implementación simple y testeable.
```

## Prompt para documentación
```
Genera documentación completa para el sistema de observers que incluya:
1. Diagrama de secuencia en formato Mermaid mostrando el flujo
2. Guía paso a paso para crear un nuevo observer
3. Comparación entre Observer clásico y Event Dispatcher moderno
4. Casos de uso comunes y ejemplos prácticos
5. Troubleshooting de problemas frecuentes

Formato Markdown profesional.
```

## Prompt para optimización
```
Revisa el sistema de observers y sugiere optimizaciones para:
1. Evitar notificar observers que no están interesados en el evento
2. Cachear la lista de observers por tipo de evento
3. Implementar lazy loading de observers pesados
4. Añadir métricas de performance (tiempo de ejecución por observer)

Mantén la simplicidad y claridad del código.
```

## Tips para mejores prompts

### ✅ Buenos prompts
- Especifican el contexto de negocio (e-commerce, pedidos)
- Mencionan las interfaces nativas de PHP a usar (SplObserver)
- Listan las acciones concretas que deben observarse
- Piden dependency injection para observers
- Consideran manejo de errores desde el inicio

### ❌ Prompts a evitar
- "Implementa observer pattern" (sin contexto)
- No especificar qué eventos observar
- Olvidar mencionar testing
- No considerar que los observers pueden fallar
- Pedir implementación compleja desde el primer prompt