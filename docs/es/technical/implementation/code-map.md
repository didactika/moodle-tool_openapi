---
id: MAP
status: draft
origin: code
sourceOfTruth: code
---

# Mapa del código

| Elemento del modelo | Tipo | Ubicación en el código | Verificado |
| --- | --- | --- | --- |
| Documento (Document) | entidad | `classes/generator/document_builder.php:55` | sí |
| Operación (Operation) | entidad | `classes/generator/document_builder.php:268` | sí |
| Método de acceso (AccessMethod) | entidad | `classes/access/access_gate.php:30` | sí |
| Alcance (Scope) | entidad | `classes/access/scope.php:27` | sí |
| Token | entidad | `db/install.xml:4` | sí |
| Regla de IP (IpRule) | entidad | `db/install.xml:23` | sí |
| Función de servicio web (WebServiceFunction) | entidad | `classes/local/service_functions.php:81` | sí |
| Servicio externo (ExternalService) | entidad | `classes/local/service_functions.php:38` | sí |
| Cambio (Change) | entidad | `classes/local/document_change.php:26` | sí |
| AccessMethodController | clase | `classes/access/access_checker.php:32` | sí |
| TokenController | página | `pages/tokens/create.php:48` | sí |
| IpRuleController | clase | `classes/form/ip_rule_form.php:33` | sí |
| DocumentController | clase | `classes/local/document_cache.php:33` | sí |
| CompareDocumentsController | clase | `classes/local/document_comparator.php:36` | sí |
| Permiso para las rutas | clase | `classes/access/api_access.php:31` | sí |
| Tipos de Moodle a JSON Schema | clase | `classes/generator/type_mapper.php:40` | sí |
| Rutas de la API de Moodle | clase | `classes/generator/core_document.php:32` | sí |
| Generación desde la línea de órdenes | clase | `classes/local/cli_generator.php:43` | sí |
| Página del visor | clase | `classes/output/documentation/viewer_page.php:40` | sí |
| Datos personales | clase | `classes/privacy/provider.php:58` | sí |
| `tool_openapi_tokens` | tabla | `db/install.xml:4` | sí |
| `tool_openapi_ip_rules` | tabla | `db/install.xml:23` | sí |
| Conmutadores de los métodos, en el navegador | módulo | `amd/src/gate_toggle.js:63` | sí |
| Visor, en el navegador | módulo | `amd/src/viewer.js:164` | sí |
