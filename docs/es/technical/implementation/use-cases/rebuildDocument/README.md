---
id: UC-016
name: rebuildDocument
title: Reconstruir el documento conservado
status: draft
origin: code
sourceOfTruth: code
---

# UC-016 Reconstruir el documento conservado — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/rebuildDocument/README.md) | [Análisis](../../../analysis/use-cases/rebuildDocument/README.md) | [Diseño](../../../design/use-cases/rebuildDocument/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/rebuildDocument/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/rebuildDocument/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `regenerate_spec_task::execute` | tarea programada | `classes/task/regenerate_spec_task.php:47` | sí |
| `document_cache::get_core` | método | `classes/local/document_cache.php:62` | sí |
| `document_builder::build` | método | `classes/generator/document_builder.php:81` | sí |
| `core_document::build` | método | `classes/generator/core_document.php:44` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La tarea deja el documento conservado | flujo principal | `tests/task/regenerate_spec_task_test.php:40` | pasa |
| También con uno ya conservado | flujo principal | `tests/task/regenerate_spec_task_test.php:54` | pasa |
| Un fallo de Moodle no da rutas | A1 | `tests/generator/core_document_test.php:46` | pasa |
