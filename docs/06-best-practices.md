# Mejores Prácticas: Patrones de Diseño con Claude Code

## 🎯 Objetivo de este documento

Este documento recopila las lecciones aprendidas, mejores prácticas y consejos para trabajar efectivamente con Claude Code en la implementación de patrones de diseño en PHP.

## 📋 Principios generales

### 1. Contexto es clave

**❌ Prompt genérico:**
```
Implementa el patrón Factory
```

**✅ Prompt contextualizado:**
```
Tengo un sistema de reportes que debe generar PDF, Excel y CSV.
Cada formato tiene lógica específica de validación y renderizado.
Necesito crear instancias del reporte correcto según el formato solicitado.
¿Qué patrón recomiendas y cómo lo implementarías en PHP 8.2?
```

**Por qué funciona mejor:**
- Claude entiende el problema de negocio real
- Puede sugerir alternativas si hay mejores opciones
- El código generado será más específico y útil
- Incluirá validaciones relevantes al dominio

### 2. Iteración progresiva

No intentes obtener la solución perfecta en un solo prompt. Construye en capas:

**Iteración 1:** Estructura básica del patrón
```
Implementa la estructura básica del patrón Strategy para cálculo de envíos
con tres estrategias simples.
```

**Iteración 2:** Añadir funcionalidades
```
Añade un Factory para crear estrategias y un sistema de validación.
```

**Iteración 3:** Refinar y optimizar
```
Optimiza el código para reducir duplicación y mejora el manejo de errores.
```

**Iteración 4:** Testing completo
```
Genera tests PHPUnit completos con casos edge y mocks apropiados.
```

### 3. Especifica requisitos técnicos

Siempre menciona:
- **Versión de PHP**: "PHP 8.2"
- **Características a usar**: "readonly properties", "tipos union", "enums"
- **Estándares**: "PSR-12", "tipos estrictos"
- **Testing**: "PHPUnit 10"
- **Documentación**: "docblocks completos"

### 4. Pide explicaciones y justificaciones
```
Implementaste el patrón Singleton para ConfigManager. Explica:
1. ¿Por qué elegiste este patrón?
2. ¿Cuáles son las desventajas?
3. ¿Cómo afecta al testing?
4. ¿Qué alternativas existen?

Luego refactoriza usando Dependency Injection.
```

Esto te ayuda a:
- Aprender el razonamiento detrás de la decisión
- Identificar problemas potenciales
- Considerar alternativas
- Mejorar tu comprensión de patrones

## 🚫 Errores comunes a evitar

### Error 1: Patrones por usar patrones

**Problema:**
```
Quiero usar el patrón Abstract Factory en mi proyecto
```

**Mejor enfoque:**
```
Tengo este problema [descripción]. ¿Qué patrón recomiendas?
```

**Lección:** Los patrones son soluciones a problemas específicos, no metas en sí mismas.

### Error 2: Copiar código sin entender

**Problema:** Copiar el código generado sin leer ni entender qué hace.

**Mejor enfoque:**
- Lee el código generado línea por línea
- Pide explicaciones de partes no claras
- Modifica y adapta a tu contexto específico
- Escribe tests para verificar comportamiento

### Error 3: No testear el código generado

**Problema:** Asumir que el código de Claude está perfecto y funcionará sin problemas.

**Mejor enfoque:**
- Siempre pide tests junto con la implementación
- Ejecuta los tests antes de integrar
- Añade tus propios casos edge
- Verifica el código manualmente

### Error 4: Prompts demasiado complejos

**Problema:**
```
Implementa un sistema completo con Strategy, Repository, Observer,
Factory, Singleton, y Decorator patterns, con tests, documentación,
CI/CD, Docker, y base de datos optimizada.
```

**Mejor enfoque:** Divide en prompts más pequeños y manejables, construye paso a paso.

### Error 5: Ignorar el código legacy

**Problema:** Intentar reescribir todo desde cero en lugar de refactorizar.

**Mejor enfoque:**
```
Tengo este código legacy [pegar código]. 
Ayúdame a refactorizarlo incrementalmente aplicando [patrón].
Mantén la funcionalidad existente y los tests pasando.
```

## 💡 Consejos prácticos

### Consejo 1: Usa Claude como revisor de código

Después de implementar algo:
```
Revisa este código y sugiere mejoras en:
1. Seguridad
2. Performance  
3. Mantenibilidad
4. Adherencia a principios SOLID
5. Casos edge no contemplados
```

### Consejo 2: Genera documentación junto con código
```
Para el código anterior, genera:
1. README con ejemplos de uso
2. Docblocks en todas las clases y métodos
3. Diagrama de clases en Mermaid
4. Guía de troubleshooting
```

### Consejo 3: Pide alternativas y trade-offs
```
Implementaste el patrón X. Muéstrame cómo se vería con el patrón Y.
¿Cuáles son los trade-offs entre ambos enfoques?
```

### Consejo 4: Solicita migraciones graduales
```
Tengo este código usando [patrón/enfoque antiguo].
Crea un plan de migración paso a paso hacia [patrón/enfoque nuevo]
que no rompa la funcionalidad existente.
```

### Consejo 5: Aprende de los prompts que funcionan

Guarda los prompts que generen buenos resultados en archivos `.md` para reutilizarlos y adaptarlos en el futuro.

## 🎓 Cuándo usar cada patrón

### Strategy Pattern
**Usar cuando:**
- Tienes múltiples algoritmos para la misma operación
- Los algoritmos cambian frecuentemente
- Quieres poder cambiar el algoritmo en runtime

**No usar cuando:**
- Solo hay una forma de hacer algo
- Los algoritmos no cambian nunca
- La complejidad adicional no vale la pena

### Repository Pattern
**Usar cuando:**
- Necesitas abstraer la capa de persistencia
- Quieres testear sin base de datos
- Puedes cambiar de tecnología de BD en el futuro
- La aplicación tiene lógica de negocio compleja

**No usar cuando:**
- Aplicación CRUD muy simple
- Ya usas un ORM robusto que abstrae bien
- El overhead no justifica el beneficio

### Observer Pattern / Event Dispatcher
**Usar cuando:**
- Múltiples componentes necesitan reaccionar a eventos
- Quieres desacoplar productores de consumidores
- Las acciones a ejecutar pueden cambiar dinámicamente

**No usar cuando:**
- Solo hay un consumidor de eventos
- La lógica es simple y directa
- El desacoplamiento no aporta valor

### Builder Pattern
**Usar cuando:**
- Los objetos tienen muchos parámetros opcionales
- La construcción del objeto es compleja
- Quieres una API fluida y legible

**No usar cuando:**
- Los objetos son simples (pocos parámetros)
- No hay variabilidad en la construcción
- El constructor normal es suficiente

## 🔧 Integración con tu proyecto

### Paso 1: Evalúa tu necesidad real
- ¿Qué problema estás tratando de resolver?
- ¿Un patrón realmente ayuda o añade complejidad innecesaria?
- ¿Hay alternativas más simples?

### Paso 2: Elige el patrón apropiado
- Consulta este repositorio para ver ejemplos
- Usa Claude para recibir recomendaciones
- Considera trade-offs y alternativas

### Paso 3: Adapta, no copies
- Los ejemplos son punto de partida, no solución final
- Adapta a tu contexto específico
- Mantén la simplicidad cuando sea posible

### Paso 4: Testea exhaustivamente
- Usa los tests del repositorio como referencia
- Añade tests específicos a tu caso de uso
- Verifica casos edge de tu dominio

### Paso 5: Documenta tus decisiones
- Por qué elegiste este patrón
- Qué alternativas consideraste
- Qué trade-offs aceptaste

## 📊 Métricas de éxito

Un patrón está bien implementado cuando:

✅ **Código más mantenible:** Cambios futuros son más fáciles
✅ **Mejor testabilidad:** Los tests son más simples y claros
✅ **Menor acoplamiento:** Los componentes son más independientes
✅ **Mayor cohesión:** Cada clase tiene una responsabilidad clara
✅ **Equipo lo entiende:** Otros desarrolladores comprenden el código

Un patrón está mal aplicado cuando:

❌ **Aumenta complejidad sin beneficio claro**
❌ **Hace el código más difícil de entender**
❌ **Los tests son más complejos**
❌ **Nadie del equipo lo entiende**
❌ **Se usó "porque es una best practice"**

## 🚀 Siguientes pasos

### Para seguir aprendiendo:

1. **Practica con casos reales:** Usa estos patrones en proyectos reales
2. **Lee código de calidad:** Explora frameworks como Symfony, Laravel
3. **Refactoriza código existente:** Mejora código legacy aplicando patrones
4. **Comparte conocimiento:** Enseña a otros lo que aprendiste
5. **Experimenta:** Prueba combinaciones de patrones

### Recursos adicionales en este repositorio:

- [Prompts reutilizables](../prompts/) - Colección de prompts que funcionan
- [Ejemplos ejecutables](../examples/) - Código que puedes ejecutar inmediatamente
- [Tests de referencia](../tests/) - Ejemplos de testing completo

## 🤝 Contribuciones

Si descubres mejores formas de trabajar con Claude Code y patrones:

1. Documenta tu enfoque
2. Crea un ejemplo funcional
3. Comparte los prompts que funcionaron
4. Abre un Pull Request

## ✨ En resumen ...

Los patrones de diseño son herramientas poderosas, pero deben usarse con criterio. Claude Code acelera enormemente su implementación, pero la responsabilidad de decidir **si** usar un patrón y **cómo** adaptarlo a tu contexto sigue siendo tuya.

**Regla de oro:** Si no puedes explicar por qué usas un patrón, probablemente no deberías usarlo.

**Recuerda:**
- Contexto > Dogma
- Simplicidad > Complejidad
- Comprensión > Memorización
- Práctica > Teoría

¡Feliz coding! 🚀
```