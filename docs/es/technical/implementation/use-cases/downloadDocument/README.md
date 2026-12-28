---
id: UC-012
name: downloadDocument
title: Descargar el documento
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Descargar el documento — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/downloadDocument/README.md) | [Análisis](../../../analysis/use-cases/downloadDocument/README.md) | [Diseño](../../../design/use-cases/downloadDocument/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/downloadDocument/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/downloadDocument/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `documentation\page::export_for_template` | método | `classes/output/documentation/page.php:42` | sí |
| `download.php` | página | `pages/documentation/download.php:61` | sí |
| `yaml_encoder::encode` | método | `classes/generator/yaml_encoder.php:60` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Se ofrecen los dos formatos | flujo principal | `tests/output/documentation_page_test.php:36` | pasa |
| Faltan las rutas y lo indica | A2, RN-015 | `tests/generator/api_composer_test.php:144` | pasa |
| El texto del YAML es seguro | flujo principal | `tests/generator/yaml_encoder_test.php:113` | pasa |
| Sin prueba automática | la propia página `download.php`, A1 |  | sin ejecutar |
