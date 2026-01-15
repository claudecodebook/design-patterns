# Design Patterns - Prompts para IA

Colección de prompts diseñados para programación asistida por IA, enfocados en la implementación de patrones de diseño en PHP.

## Finalidad

Este proyecto demuestra cómo utilizar prompts efectivos para guiar a asistentes de IA en la creación de código limpio y bien estructurado. Cada patrón incluye:

- **Prompts**: Instrucciones paso a paso para generar el código con IA
- **Documentación**: Explicación del patrón y su implementación
- **Ejemplos**: Código funcional generado siguiendo los prompts

## Patrones incluidos

| Patrón | Prompt | Documentación |
|--------|--------|---------------|
| Strategy | [prompts/strategy-prompts.md](prompts/strategy-prompts.md) | [docs/01-strategy-pattern.md](docs/01-strategy-pattern.md) |
| Repository | [prompts/repository-prompts.md](prompts/repository-prompts.md) | [docs/02-repository-pattern.md](docs/02-repository-pattern.md) |
| Observer | [prompts/observer-prompts.md](prompts/observer-prompts.md) | [docs/03-observer-pattern.md](docs/03-observer-pattern.md) |
| Event Dispatcher | [prompts/event-dispatcher-prompts.md](prompts/event-dispatcher-prompts.md) | [docs/04-event-dispatcher.md](docs/04-event-dispatcher.md) |
| Builder | [prompts/builder-prompts.md](prompts/builder-prompts.md) | [docs/05-builder-pattern.md](docs/05-builder-pattern.md) |

## Requisitos

- PHP >= 8.1
- Composer

## Instalación

```bash
composer install
```

## Tests

```bash
composer test
```

## 📖 Autor

Este proyecto es parte del libro **"Claude Code para desarrolladores"** y está diseñado con fines educativos.

## 🌐 Web

[www.claudecode.es](https://www.claudecode.es)