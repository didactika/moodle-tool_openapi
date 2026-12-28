---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Catálogo de requisitos

Los requisitos se leyeron en el código. Su prioridad es una propuesta hasta que alguien la confirme (Q-004).

## Funcionales

| ID | Requisito | Prioridad | Origen | Confirmado por | Casos de uso |
| --- | --- | --- | --- | --- | --- |
| RF-001 | El sitio describe en un documento OpenAPI todas sus funciones de servicios web. | Debe | `classes/generator/document_builder.php:81` | Q-004 | UC-001 |
| RF-002 | El documento se lee solo por los métodos que activa el administrador. | Debe | `classes/access/access_checker.php:64`, `pages/access_control/toggle.php:45` | Q-004 | UC-001, UC-002 |
| RF-003 | El administrador crea, revisa y elimina tokens que solo leen el documento. | Debe | `pages/tokens/create.php:52`, `pages/tokens/delete.php:52` | Q-004 | UC-003, UC-004, UC-005 |
| RF-004 | El administrador permite que ciertas direcciones lean el documento sin credencial. | Debe | `pages/ip_rules/create.php:48`, `classes/access/ip_gate.php:52` | Q-004 | UC-006, UC-007, UC-008, UC-009 |
| RF-005 | Un lector recibe solo las funciones del servicio pedido y de su alcance. | Debe | `classes/access/scope.php:119`, `classes/generator/service_filter.php:43` | Q-004 | UC-001 |
| RF-006 | El documento se da para el protocolo REST o RESTful, en la versión 3.1 o 3.0, y en JSON o YAML. | Debería | `classes/generator/restful_converter.php:52`, `classes/generator/openapi_downgrader.php:52`, `classes/generator/yaml_encoder.php:60` | Q-004 | UC-001, UC-010, UC-012, UC-014 |
| RF-007 | El documento también puede describir las rutas de la API de Moodle, solas o con las funciones. | Debería | `classes/generator/api_composer.php:64` | Q-004 | UC-001, UC-010, UC-011, UC-012, UC-014 |
| RF-008 | El administrador explora el documento y prueba sus operaciones dentro del sitio. | Debería | `pages/documentation/viewer.php:49`, `amd/src/viewer.js:164` | Q-004 | UC-010, UC-011 |
| RF-009 | El administrador descarga el documento completo. | Debería | `pages/documentation/download.php:61` | Q-004 | UC-012 |
| RF-010 | El documento está listo antes de que se pida, y se puede renovar cuando se quiera. | Debería | `classes/task/regenerate_spec_task.php:47`, `classes/local/document_cache.php:79` | Q-004 | UC-013, UC-016 |
| RF-011 | El documento se escribe desde la línea de órdenes, sin petición ni credencial. | Debería | `classes/local/cli_generator.php:57` | Q-004 | UC-014 |
| RF-012 | Dos documentos se comparan para saber qué cambios rompen un cliente. | Podría | `classes/local/document_comparator.php:94` | Q-004 | UC-015 |
| RF-013 | Crear y eliminar un token queda en el registro del sitio. | Debería | `classes/event/token_created.php:32`, `classes/event/token_deleted.php:35` | Q-004 | UC-004, UC-005 |

## No funcionales

| ID | Atributo de calidad | Requisito | Medida | Prioridad |
| --- | --- | --- | --- | --- |
| RNF-001 | Compatibilidad | El plugin funciona en Moodle 4.5 a 5.2, con PostgreSQL y MariaDB. | 10 ejecuciones automáticas de las pruebas pasan en Moodle 4.5 y 5.2, con PHP 8.1 a 8.4. | Debe |
| RNF-002 | Seguridad | Nadie lee el documento de una instalación nueva, y una copia robada de la base de datos no contiene el texto de ningún token. | 0 de 4 métodos activados tras instalar (RN-001); 1 resumen y 0 textos por cada token (RN-009). | Debe |
| RNF-003 | Rendimiento | Una lectura no construye el documento mientras está conservado. | 1 reconstrucción cada hora (`db/tasks.php:32`). El límite de tiempo está abierto: Q-002. | Debería |
| RNF-004 | Privacidad | El plugin declara y exporta quién creó cada token, y lo olvida cuando se eliminan sus datos. | 1 tabla declarada; pasan 7 pruebas del proveedor. | Debe |
| RNF-005 | Independencia | El visor no carga nada de fuera del sitio. | 0 ficheros de otros servidores; Swagger UI viene en el plugin (`thirdpartylibs.xml`). | Debería |
| RNF-006 | Localización | Todos los textos de la interfaz están traducidos al inglés, español, portugués, italiano y francés. Los textos de Swagger UI se quedan en inglés. | 5 idiomas con 96 textos cada uno. | Debería |

## Reglas de negocio

Las reglas están en el [modelo de dominio](../domain/README.md); cada caso de uso repite las que aplica.
