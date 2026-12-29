---
id: UC-001
name: readDocument
title: Read the document
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Read the document — implementation

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/readDocument/README.md) | [Analysis](../../../analysis/use-cases/readDocument/README.md) | [Design](../../../design/use-cases/readDocument/README.md) | **Implementation** | [Tests](../../../implementation/use-cases/readDocument/README.md#tests) |

Design: [README](../../../design/use-cases/readDocument/README.md)

## Code

| Element | Kind | Location | Verified |
| --- | --- | --- | --- |
| `openapi.php` | page | `openapi.php:85` | yes |
| `access_checker::authorize` | method | `classes/access/access_checker.php:64` | yes |
| `session_gate::authorize` | method | `classes/access/session_gate.php:58` | yes |
| `ip_gate::authorize` | method | `classes/access/ip_gate.php:52` | yes |
| `token_gate::authorize` | method | `classes/access/token_gate.php:47` | yes |
| `wstoken_gate::authorize` | method | `classes/access/wstoken_gate.php:56` | yes |
| `api_access::refusal` | method | `classes/access/api_access.php:40` | yes |
| `document_cache::get` | method | `classes/local/document_cache.php:45` | yes |
| `service_filter::filter` | method | `classes/generator/service_filter.php:43` | yes |
| `scope::restrict` | method | `classes/access/scope.php:119` | yes |
| `restful_converter::convert` | method | `classes/generator/restful_converter.php:52` | yes |
| `api_composer::compose` | method | `classes/generator/api_composer.php:64` | yes |
| `openapi_downgrader::to_3_0` | method | `classes/generator/openapi_downgrader.php:52` | yes |
| `yaml_encoder::encode` | method | `classes/generator/yaml_encoder.php:60` | yes |

## Tests

| Test | Covers | Location | Result |
| --- | --- | --- | --- |
| The first method that accepts wins | main flow | `tests/access/access_checker_test.php:151` | passing |
| No method, no document | A2, RN-001 | `tests/access/access_checker_test.php:132` | passing |
| A method that is off is never asked | A2, RN-001 | `tests/access/access_checker_test.php:167` | passing |
| A session that may see everything | RN-002 | `tests/access/session_gate_test.php:55` | passing |
| A session limited to a service | RN-002 | `tests/access/session_gate_test.php:91` | passing |
| A rule gives its scope | RN-003 | `tests/access/ip_gate_test.php:84` | passing |
| A token gives its scope and keeps its use | RN-004 | `tests/access/token_gate_test.php:99` | passing |
| A token used from another address | A2, RN-004 | `tests/access/token_gate_test.php:143` | passing |
| A web service token gives its service | RN-005 | `tests/access/wstoken_gate_test.php:140` | passing |
| A web service token that expired | A2, RN-005 | `tests/access/wstoken_gate_test.php:155` | passing |
| The routes with a limited scope | A3, RN-007 | `tests/access/api_access_test.php:38` | passing |
| The document of a service | RN-006 | `tests/generator/service_filter_test.php:58` | passing |
| A service that does not exist | A4 | `tests/generator/service_filter_test.php:102` | passing |
| The document of a scope | RN-006 | `tests/access/scope_test.php:106` | passing |
| The document is kept once built | A5, RN-016 | `tests/local/document_cache_test.php:58` | passing |
| Every function has its path | RN-013 | `tests/generator/document_builder_test.php:60` | passing |
| A function that cannot be described | RN-013 | `tests/generator/document_builder_test.php:75` | passing |
| The group of a function of Moodle | RN-014 | `tests/generator/tag_mapper_test.php:43` | passing |
| The routes keep their server | RN-015 | `tests/generator/api_composer_test.php:87` | passing |
| The routes are missing and it says so | A6, RN-015 | `tests/generator/api_composer_test.php:144` | passing |
| The other protocol | main flow | `tests/generator/restful_converter_test.php:33` | passing |
| Version 3.0 | RN-021 | `tests/generator/openapi_downgrader_test.php:58` | passing |
| No automated test | the page `openapi.php` itself: parameters, codes and format, A1 |  | not run |
