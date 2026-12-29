---
id: UC-016
name: rebuildDocument
title: Reconstruir el documento conservado
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Reconstruir el documento conservado — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/rebuildDocument/README.md) | [Análisis](../../../analysis/use-cases/rebuildDocument/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/rebuildDocument/README.md) | [Pruebas](../../../implementation/use-cases/rebuildDocument/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/rebuildDocument/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `regenerate_spec_task::execute` | tarea programada | `classes/task/regenerate_spec_task.php:47` |
| `document_cache::get_core` | método | `classes/local/document_cache.php:62` |
| `document_builder::build` | método | `classes/generator/document_builder.php:81` |
| `core_document::build` | método | `classes/generator/core_document.php:44` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `regenerate_spec_task::execute()` | ninguna | `void` | ninguno |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| caché `document` | eliminación y creación |
| `external_functions` | lectura |
