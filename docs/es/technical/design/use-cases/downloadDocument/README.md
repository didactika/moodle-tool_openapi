---
id: UC-012
name: downloadDocument
title: Descargar el documento
status: draft
origin: code
sourceOfTruth: code
---

# UC-012 Descargar el documento — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/downloadDocument/README.md) | [Análisis](../../../analysis/use-cases/downloadDocument/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/downloadDocument/README.md) | [Pruebas](../../../implementation/use-cases/downloadDocument/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/downloadDocument/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `documentation\page::export_for_template` | método | `classes/output/documentation/page.php:42` |
| `download.php` | página | `pages/documentation/download.php:61` |
| `yaml_encoder::encode` | método | `classes/generator/yaml_encoder.php:60` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/documentation/download.php` | `format`, `api`, `protocol`, `inline` | el fichero, o el documento en la respuesta con `inline` | falta la capacidad; valor que no existe |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| caché `document` | lectura, o creación si no está conservado |
