# Prompts para Event Dispatcher

## Prompt inicial básico
```
Implementa un EventDispatcher moderno para el sistema de pedidos que:

1. Use clases de eventos inmutables (no strings)
2. Soporte prioridades en los listeners (mayor prioridad primero)
3. Permita detener la propagación de eventos
4. Sea fácil de testear y type-safe

Eventos necesarios: OrderCompletedEvent, OrderCancelledEvent
Listeners: EmailConfirmation, InventoryUpdate, FraudDetection

Usa PHP 8.2 con readonly properties y tipos estrictos.
```

## Prompt de refinamiento - Clase base de eventos
```
El EventDispatcher funciona bien, pero necesito mejorar la estructura de eventos:

1. Crear una clase base Event abstracta con:
   - Método stopPropagation()
   - Método isPropagationStopped()
   - Timestamp de creación automático
   
2. OrderCompletedEvent y OrderCancelledEvent deben extender Event

3. Los eventos deben ser inmutables (readonly properties)

4. Añadir docblocks completos

Mantén el EventDispatcher compatible con esta nueva estructura.
```

## Prompt de refinamiento - Auto-registro de listeners
```
Actualmente hay que registrar cada listener manualmente. Mejora esto:

1. Crea una interfaz EventListenerInterface con método getSubscribedEvents()
2. Método addSubscriber() que registra automáticamente el listener para sus eventos
3. Soporte para múltiples eventos por listener
4. Prioridad por defecto configurable

Ejemplo de uso:
$dispatcher->addSubscriber(new EmailListener());
// Se auto-registra para los eventos que declare en getSubscribedEvents()
```

## Prompt de refinamiento - Testing
```
Genera tests PHPUnit completos para el EventDispatcher.
Incluye tests para:
- Registro de listeners funciona correctamente
- Dispatch llama a los listeners apropiados
- Prioridades se respetan (mayor primero)
- Stop propagation detiene listeners subsecuentes
- Múltiples listeners para el mismo evento
- Listeners que lanzan excepciones

Usa PHPUnit 10 con mocks y tipos estrictos.
```

## Prompt para manejo de errores
```
El EventDispatcher actual no maneja errores de listeners. Mejóralo:

1. Si un listener lanza excepción, capturarla y continuar con los demás
2. Recolectar todas las excepciones ocurridas
3. Opción de configurar si debe lanzar excepciones o solo registrarlas
4. Logging de errores con contexto del evento y listener

Añade un método getErrors() que retorne array de excepciones ocurridas.
```

## Prompt para listeners asíncronos
```
Algunos eventos no necesitan procesamiento síncrono. Diseña un sistema que:

1. Permita marcar eventos como AsyncEvent
2. EventDispatcher detecte eventos async y los encole
3. Un worker simple que procese la cola
4. Los listeners normales siguen siendo síncronos
5. Mantenga compatibilidad con código existente

No uses frameworks externos, implementación simple con archivos o base de datos.
PHP 8.2, enfoque pragmático y testeable.
```

## Prompt para middleware de eventos
```
Necesito añadir middleware al EventDispatcher para funcionalidad transversal:

1. Logging automático de todos los eventos despachados
2. Performance monitoring (tiempo de ejecución por listener)
3. Validación de eventos antes de despachar
4. Cache de resultados de ciertos eventos

Diseña un sistema de middleware que:
- Se ejecute antes/después de despachar eventos
- Sea componible (múltiples middleware)
- No modifique el EventDispatcher actual
- Use Decorator pattern

PHP 8.2 con tipos estrictos.
```

## Prompt para documentación
```
Genera documentación completa para el EventDispatcher que incluya:

1. Diagrama de clases en formato Mermaid
2. Diagrama de secuencia mostrando dispatch de un evento
3. Guía paso a paso para crear nuevos eventos y listeners
4. Comparación con Observer pattern clásico
5. Ejemplos de casos de uso reales
6. Best practices y errores comunes
7. Cómo migrar de SplObserver a EventDispatcher

Formato Markdown profesional con ejemplos de código.
```

## Prompt para integración con frameworks
```
Muestra cómo integrar el EventDispatcher con:

1. Laravel (sin usar el EventDispatcher nativo)
2. Symfony (como alternativa al nativo)
3. Un contenedor DI personalizado
4. Sistema de plugins/extensiones

Para cada caso:
- Setup y configuración
- Registro automático de listeners
- Ejemplos de uso
- Testing

No modifiques el EventDispatcher, solo muestra integración.
```

## Prompt para optimización
```
Revisa el EventDispatcher y optimiza para:

1. Grandes cantidades de eventos (1000+ por request)
2. Muchos listeners registrados (50+)
3. Listeners pesados que se usan raramente (lazy loading)
4. Cachear el mapping de eventos a listeners
5. Reducir memory footprint

Mantén la API pública sin cambios, solo optimizaciones internas.
Incluye benchmarks antes/después.
```

## Tips para mejores prompts

### ✅ Buenos prompts
- Piden clases de eventos inmutables (readonly)
- Especifican necesidad de prioridades desde el inicio
- Mencionan stop propagation como requisito
- Incluyen casos de uso concretos del dominio
- Consideran testabilidad en el diseño
- Piden type safety explícito

### ❌ Prompts a evitar
- "Crea un event dispatcher genérico" (sin contexto)
- No especificar eventos concretos del dominio
- Olvidar mencionar prioridades de ejecución
- No considerar manejo de errores
- Pedir implementación completa en un solo prompt
- Ignorar diferencias con Observer pattern