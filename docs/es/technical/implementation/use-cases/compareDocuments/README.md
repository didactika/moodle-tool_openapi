---
id: UC-015
name: compareDocuments
title: Comparar dos documentos
status: draft
origin: code
sourceOfTruth: code
---

# UC-015 Comparar dos documentos — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/compareDocuments/README.md) | [Análisis](../../../analysis/use-cases/compareDocuments/README.md) | [Diseño](../../../design/use-cases/compareDocuments/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/compareDocuments/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/compareDocuments/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `compare.php` | orden | `cli/compare.php:76` | sí |
| `document_comparator::load` | método | `classes/local/document_comparator.php:70` | sí |
| `document_comparator::compare` | método | `classes/local/document_comparator.php:94` | sí |
| `comparison_report::render` | método | `classes/local/comparison_report.php:40` | sí |
| `comparison_report::exit_code` | método | `classes/local/comparison_report.php:55` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Dos documentos iguales | flujo principal | `tests/local/document_comparator_test.php:77` | pasa |
| Operaciones añadidas y eliminadas | flujo principal, RN-019 | `tests/local/document_comparator_test.php:86` | pasa |
| Lo que rompe una petición | RN-019 | `tests/local/document_comparator_test.php:100` | pasa |
| Lo que rompe una respuesta | RN-019 | `tests/local/document_comparator_test.php:134` | pasa |
| Los tres formatos | flujo principal | `tests/local/comparison_report_test.php:45` | pasa |
| Documentos que no se pueden comparar | A1 | `tests/local/document_comparator_test.php:235` | pasa |
| Ficheros que no son documentos | A1 | `tests/local/document_comparator_test.php:252` | pasa |
| Cómo termina la orden | A2 | `tests/local/comparison_report_test.php:31` | pasa |
| Sin prueba automática | la propia orden `cli/compare.php` |  | sin ejecutar |
