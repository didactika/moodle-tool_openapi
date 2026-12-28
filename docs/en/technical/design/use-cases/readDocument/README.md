---
id: UC-001
name: readDocument
title: Read the document
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Read the document — design realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readDocument/README.md) | [Analysis](../../../analysis/use-cases/readDocument/README.md) | **Design** | [Implementation](../../../implementation/use-cases/readDocument/README.md) | [Tests](../../../implementation/use-cases/readDocument/README.md#tests) |

Analysis: [README](../../../analysis/use-cases/readDocument/README.md)

## Elements

| Design element | Kind | Code target |
| --- | --- | --- |
| `openapi.php` | page | `openapi.php:85` |
| `access_checker::authorize` | method | `classes/access/access_checker.php:64` |
| `session_gate::authorize` | method | `classes/access/session_gate.php:58` |
| `ip_gate::authorize` | method | `classes/access/ip_gate.php:52` |
| `token_gate::authorize` | method | `classes/access/token_gate.php:47` |
| `wstoken_gate::authorize` | method | `classes/access/wstoken_gate.php:54` |
| `api_access::refusal` | method | `classes/access/api_access.php:40` |
| `document_cache::get` | method | `classes/local/document_cache.php:45` |
| `service_filter::filter` | method | `classes/generator/service_filter.php:43` |
| `scope::restrict` | method | `classes/access/scope.php:119` |
| `restful_converter::convert` | method | `classes/generator/restful_converter.php:52` |
| `api_composer::compose` | method | `classes/generator/api_composer.php:64` |
| `openapi_downgrader::to_3_0` | method | `classes/generator/openapi_downgrader.php:52` |
| `yaml_encoder::encode` | method | `classes/generator/yaml_encoder.php:60` |

## Sequence

![Sequence](./sequence.svg)

## Contracts

| Operation | Input | Output | Errors |
| --- | --- | --- | --- |
| `openapi.php` | `service`, `version`, `format`, `protocol`, `api`; `Authorization: Bearer` or `wstoken` | the document in JSON or YAML | `invalid_version`, `invalid_format`, `invalid_protocol`, `invalid_api`, `invalid_service`, `service_not_allowed_with_api`, `api_not_allowed`, `access_denied` |

## Data touched

| Table or entity | Operation |
| --- | --- |
| `tool_openapi_tokens` | read; update of `lastused` |
| `tool_openapi_ip_rules` | read |
| `external_tokens`, `external_services`, `external_services_functions` | read |
| cache `document` | read, or creation in A5 |
