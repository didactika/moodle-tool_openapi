---
id: UC-001
name: readDocument
title: Leer el documento
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Leer el documento — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readDocument/README.md) | [Análisis](../../../analysis/use-cases/readDocument/README.md) | [Diseño](../../../design/use-cases/readDocument/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/readDocument/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/readDocument/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `openapi.php` | página | `openapi.php:85` | sí |
| `access_checker::authorize` | método | `classes/access/access_checker.php:64` | sí |
| `session_gate::authorize` | método | `classes/access/session_gate.php:58` | sí |
| `ip_gate::authorize` | método | `classes/access/ip_gate.php:52` | sí |
| `token_gate::authorize` | método | `classes/access/token_gate.php:47` | sí |
| `wstoken_gate::authorize` | método | `classes/access/wstoken_gate.php:56` | sí |
| `api_access::refusal` | método | `classes/access/api_access.php:40` | sí |
| `document_cache::get` | método | `classes/local/document_cache.php:45` | sí |
| `service_filter::filter` | método | `classes/generator/service_filter.php:43` | sí |
| `scope::restrict` | método | `classes/access/scope.php:119` | sí |
| `restful_converter::convert` | método | `classes/generator/restful_converter.php:52` | sí |
| `api_composer::compose` | método | `classes/generator/api_composer.php:64` | sí |
| `openapi_downgrader::to_3_0` | método | `classes/generator/openapi_downgrader.php:52` | sí |
| `yaml_encoder::encode` | método | `classes/generator/yaml_encoder.php:60` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| Gana el primer método que acepta | flujo principal | `tests/access/access_checker_test.php:151` | pasa |
| Sin métodos no hay documento | A2, RN-001 | `tests/access/access_checker_test.php:132` | pasa |
| A un método desactivado nunca se le pregunta | A2, RN-001 | `tests/access/access_checker_test.php:167` | pasa |
| Una sesión que puede verlo todo | RN-002 | `tests/access/session_gate_test.php:55` | pasa |
| Una sesión limitada a un servicio | RN-002 | `tests/access/session_gate_test.php:91` | pasa |
| Una regla da su alcance | RN-003 | `tests/access/ip_gate_test.php:84` | pasa |
| Un token da su alcance y conserva su uso | RN-004 | `tests/access/token_gate_test.php:99` | pasa |
| Un token usado desde otra dirección | A2, RN-004 | `tests/access/token_gate_test.php:143` | pasa |
| Un token de servicio web da su servicio | RN-005 | `tests/access/wstoken_gate_test.php:140` | pasa |
| Un token de servicio web caducado | A2, RN-005 | `tests/access/wstoken_gate_test.php:155` | pasa |
| Las rutas con un alcance limitado | A3, RN-007 | `tests/access/api_access_test.php:38` | pasa |
| El documento de un servicio | RN-006 | `tests/generator/service_filter_test.php:58` | pasa |
| Un servicio que no existe | A4 | `tests/generator/service_filter_test.php:102` | pasa |
| El documento de un alcance | RN-006 | `tests/access/scope_test.php:106` | pasa |
| El documento se conserva una vez construido | A5, RN-016 | `tests/local/document_cache_test.php:58` | pasa |
| Cada función tiene su ruta | RN-013 | `tests/generator/document_builder_test.php:60` | pasa |
| Una función que no se puede describir | RN-013 | `tests/generator/document_builder_test.php:75` | pasa |
| El grupo de una función de Moodle | RN-014 | `tests/generator/tag_mapper_test.php:43` | pasa |
| Las rutas conservan su servidor | RN-015 | `tests/generator/api_composer_test.php:87` | pasa |
| Faltan las rutas y lo indica | A6, RN-015 | `tests/generator/api_composer_test.php:144` | pasa |
| El otro protocolo | flujo principal | `tests/generator/restful_converter_test.php:33` | pasa |
| La versión 3.0 | RN-021 | `tests/generator/openapi_downgrader_test.php:58` | pasa |
| Sin prueba automática | la propia página `openapi.php`: parámetros, códigos y formato, A1 |  | sin ejecutar |
