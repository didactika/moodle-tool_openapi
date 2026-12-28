---
id: UC-001
name: readDocument
title: Leer el documento
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Leer el documento — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readDocument/README.md) | [Análisis](../../../analysis/use-cases/readDocument/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/readDocument/README.md) | [Pruebas](../../../implementation/use-cases/readDocument/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/readDocument/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `openapi.php` | página | `openapi.php:85` |
| `access_checker::authorize` | método | `classes/access/access_checker.php:64` |
| `session_gate::authorize` | método | `classes/access/session_gate.php:58` |
| `ip_gate::authorize` | método | `classes/access/ip_gate.php:52` |
| `token_gate::authorize` | método | `classes/access/token_gate.php:47` |
| `wstoken_gate::authorize` | método | `classes/access/wstoken_gate.php:56` |
| `api_access::refusal` | método | `classes/access/api_access.php:40` |
| `document_cache::get` | método | `classes/local/document_cache.php:45` |
| `service_filter::filter` | método | `classes/generator/service_filter.php:43` |
| `scope::restrict` | método | `classes/access/scope.php:119` |
| `restful_converter::convert` | método | `classes/generator/restful_converter.php:52` |
| `api_composer::compose` | método | `classes/generator/api_composer.php:64` |
| `openapi_downgrader::to_3_0` | método | `classes/generator/openapi_downgrader.php:52` |
| `yaml_encoder::encode` | método | `classes/generator/yaml_encoder.php:60` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `openapi.php` | `service`, `version`, `format`, `protocol`, `api`; `Authorization: Bearer` o `wstoken` | el documento en JSON o YAML | `invalid_version`, `invalid_format`, `invalid_protocol`, `invalid_api`, `invalid_service`, `service_not_allowed_with_api`, `api_not_allowed`, `access_denied` |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `tool_openapi_tokens` | lectura; actualización de `lastused` |
| `tool_openapi_ip_rules` | lectura |
| `external_tokens`, `external_services`, `external_services_functions` | lectura |
| caché `document` | lectura, o creación en A5 |
