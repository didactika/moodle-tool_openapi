---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Code map

| Model element | Kind | Code location | Verified |
| --- | --- | --- | --- |
| Document | entity | `classes/generator/document_builder.php:55` | yes |
| Operation | entity | `classes/generator/document_builder.php:268` | yes |
| AccessMethod | entity | `classes/access/access_gate.php:30` | yes |
| Scope | entity | `classes/access/scope.php:27` | yes |
| Token | entity | `db/install.xml:4` | yes |
| IpRule | entity | `db/install.xml:23` | yes |
| WebServiceFunction | entity | `classes/local/service_functions.php:81` | yes |
| ExternalService | entity | `classes/local/service_functions.php:38` | yes |
| Change | entity | `classes/local/document_change.php:26` | yes |
| AccessMethodController | class | `classes/access/access_checker.php:32` | yes |
| TokenController | page | `pages/tokens/create.php:48` | yes |
| IpRuleController | class | `classes/form/ip_rule_form.php:33` | yes |
| DocumentController | class | `classes/local/document_cache.php:33` | yes |
| CompareDocumentsController | class | `classes/local/document_comparator.php:36` | yes |
| Permission for the routes | class | `classes/access/api_access.php:31` | yes |
| Types of Moodle to JSON Schema | class | `classes/generator/type_mapper.php:40` | yes |
| Routes of the Moodle API | class | `classes/generator/core_document.php:32` | yes |
| Generation from the command line | class | `classes/local/cli_generator.php:43` | yes |
| Page of the viewer | class | `classes/output/documentation/viewer_page.php:40` | yes |
| Personal data | class | `classes/privacy/provider.php:58` | yes |
| `tool_openapi_tokens` | table | `db/install.xml:4` | yes |
| `tool_openapi_ip_rules` | table | `db/install.xml:23` | yes |
| Switches of the methods, in the browser | module | `amd/src/gate_toggle.js:63` | yes |
| Viewer, in the browser | module | `amd/src/viewer.js:164` | yes |
