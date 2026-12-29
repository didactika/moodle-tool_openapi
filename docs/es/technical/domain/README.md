---
id: DOM
status: draft
origin: code
sourceOfTruth: code
---

# Modelo de dominio

## Propósito

Un sitio Moodle tiene cientos de funciones de servicios web, propias y de sus plugins, y quien se conecta a él necesita saber qué recibe y qué responde cada una. Documentación OpenAPI las describe en un documento, en un formato que leen otras herramientas, y permite que el administrador decida quién lo lee. Este modelo nombra los conceptos que hay detrás; las palabras están en el [glosario](./glossary.md).

## Jerarquía de entidades

La posición vertical de una entidad expresa su importancia para el objetivo del proyecto. No es herencia ni composición UML.

| Nivel | Significado | Entidades | Por qué están aquí |
| --- | --- | --- | --- |
| 1 | Núcleo: sin ellas el proyecto no puede existir | Documento (Document) | El plugin existe para dar el documento. |
| 2 | Estructural: dependen directamente del núcleo | Operación (Operation), Método de acceso (AccessMethod), Alcance (Scope) | El documento se compone de operaciones, se lee por un método y se reduce a un alcance. |
| 3 | Detalle: precisan o especializan el nivel 2 | Token, Regla de IP (IpRule), Función de servicio web (WebServiceFunction), Servicio externo (ExternalService) | Dicen a quién aceptan dos de los métodos, y de dónde salen las operaciones y los límites. |
| 4 | Soporte: catálogos, auditoría, configuración | Cambio (Change) | Es lo que se encuentra al comparar dos documentos. |

## Diagramas

![Modelo de dominio](./domain-model.svg)

![Modelo de dominio simplificado](./domain-model-simple.svg)

## Diccionario de entidades

| Entidad | Nivel | Definición | Atributos clave | Atributos omitidos y motivo |
| --- | --- | --- | --- | --- |
| Documento (Document) | 1 | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. | `openapi`, `servers`, `security`, `tags` | Sus esquemas compartidos: son parte del formato, explicado en [el documento](page:concepts/openapi-document). |
| Operación (Operation) | 2 | Una petición que describe el documento: una función o una ruta de Moodle. | `operationId`, `tags`, `deprecated`, `requestBody`, `responses` | Las notas para herramientas, cuyos nombres empiezan por `x-moodle-`: son parte del formato. |
| Método de acceso (AccessMethod) | 2 | Una manera de aceptar a un lector: sesión, dirección, token del plugin o token de servicio web. | `name`, `enabled` | Ninguno. |
| Alcance (Scope) | 2 | Lo que puede ver un lector: todo, o algunas funciones. | `unrestricted`, `functions` | Ninguno. |
| Token | 3 | Una credencial del plugin que solo lee el documento. | `name`, `tokenhash`, `allowedfunctions`, `iprestriction`, `lastused` | Quién lo creó y cuándo: en el [modelo de datos](../design/data-model/data-model.svg). |
| Regla de IP (IpRule) | 3 | Una dirección, o un rango, que lee el documento sin credencial. | `iprange`, `description`, `allowedfunctions`, `enabled` | Fecha de creación: solo como constancia. |
| Función de servicio web (WebServiceFunction) | 3 | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. | `name`, `component` | Dónde está su código y sus capacidades: son de Moodle. |
| Servicio externo (ExternalService) | 3 | Una lista de funciones con nombre, que guarda Moodle. | `shortname`, `enabled` | Sus usuarios y condiciones: son de Moodle. |
| Cambio (Change) | 4 | Una diferencia entre dos documentos, y si rompe un cliente. | `change`, `direction`, `subject`, `breaking` | Su detalle: un texto para las personas. |

## Reglas de negocio

| ID | Regla | Entidades | Fuente |
| --- | --- | --- | --- |
| RN-001 | El documento está cerrado hasta que se activa un método. Los métodos activados se prueban en este orden: sesión, dirección IP, token del plugin, token de servicio web. El primero que acepta da el alcance; si no lo hace ninguno, no hay documento. | Método de acceso (AccessMethod), Alcance (Scope) | `classes/access/access_checker.php:49`, `classes/access/access_checker.php:64` |
| RN-002 | Una sesión lo lee todo con `tool/openapi:viewfullcatalog`. Solo con `tool/openapi:view` lee un servicio, que la petición debe nombrar. El usuario invitado nunca se acepta. | Método de acceso (AccessMethod), Alcance (Scope) | `classes/access/session_gate.php:58` |
| RN-003 | Solo cuentan las reglas de IP activadas, en el orden en que se crearon. La primera que contiene la dirección da el alcance. | Regla de IP (IpRule), Alcance (Scope) | `classes/access/ip_gate.php:52` |
| RN-004 | Un token viaja en la cabecera `Authorization: Bearer`, nunca en la dirección. Si está limitado a unas direcciones, solo se acepta desde ellas. Cada vez que se acepta, se guarda la hora de su último uso. | Token, Alcance (Scope) | `classes/access/token_gate.php:47`, `classes/access/token_gate.php:81` |
| RN-005 | Un token de servicio web de Moodle, en `wstoken`, lee las funciones de su servicio solo mientras Moodle le dejaría llamarlas: los servicios web están activados, con el protocolo REST o RESTful, y el usuario del token tiene la capacidad de ese protocolo en el contexto del token; el token es permanente, no ha caducado, admite la dirección de la petición y, si está ligado a una sesión, esta sigue abierta; su usuario está confirmado, no está eliminado ni suspendido, tiene un método de identificación activado y distinto de `nologin` y su contraseña no ha caducado; el servicio está habilitado, y su capacidad requerida y sus usuarios autorizados, con su caducidad y direcciones, admiten a ese usuario; y el modo de mantenimiento, si está activado, le deja entrar. | Método de acceso (AccessMethod), Servicio externo (ExternalService), Alcance (Scope) | `classes/access/wstoken_gate.php:67` |
| RN-006 | Un lector recibe lo que está a la vez en el servicio pedido y en su alcance. También se reducen los grupos y las funciones que quedan fuera. | Documento (Document), Alcance (Scope), Servicio externo (ExternalService) | `classes/access/scope.php:119`, `classes/generator/document_builder.php:129` |
| RN-007 | Las rutas de Moodle son solo para un alcance sin límites, y nunca junto con un servicio. | Documento (Document), Alcance (Scope) | `classes/access/api_access.php:40` |
| RN-008 | A un lector rechazado no se le dice qué método falló ni por qué. | Método de acceso (AccessMethod) | `openapi.php:87` |
| RN-009 | Solo se guarda el resumen SHA-256 de un token. Su texto se muestra una vez, al administrador que lo creó, antes de cinco minutos. | Token | `pages/tokens/create.php:54`, `pages/tokens/index.php:38`, `db/caches.php:49` |
| RN-010 | Un token no tiene fecha de caducidad y no se puede editar: se elimina y se crea otro. Crearlo y eliminarlo deja un evento en el registro. | Token | `pages/tokens/create.php:62`, `pages/tokens/delete.php:54` |
| RN-011 | Un token o una regla que se limita a unas funciones nombra al menos una. Sin ese límite, lo lee todo. | Token, Regla de IP (IpRule), Alcance (Scope) | `classes/form/token_form.php:90`, `classes/form/ip_rule_form.php:79`, `classes/access/scope.php:69` |
| RN-012 | Una dirección es una completa, su primera parte, un rango CIDR o un rango entre dos últimos números, en IPv4 o IPv6. Varias se separan con comas y todas deben ser válidas. | Regla de IP (IpRule), Token | `classes/local/ip_range_validator.php:58` |
| RN-013 | Cada función tiene una operación, en una ruta con su nombre. La que Moodle no puede describir se deja fuera y aparece en `x-moodle-skipped-functions`. | Documento (Document), Operación (Operation), Función de servicio web (WebServiceFunction) | `classes/generator/document_builder.php:81`, `classes/generator/document_builder.php:252` |
| RN-014 | Una operación se agrupa bajo el plugin que la ofrece, o bajo el subsistema de Moodle con el que empieza su nombre. | Operación (Operation) | `classes/generator/tag_mapper.php:57` |
| RN-015 | Las rutas de Moodle conservan su propio servidor y su seguridad. Si un nombre ya está ocupado, el suyo recibe el sufijo `_moodleapi`. Si Moodle no puede describirlas, el documento se sirve sin ellas e incluye `core` en `x-moodle-skipped-apis`. | Documento (Document), Operación (Operation) | `classes/generator/api_composer.php:117`, `classes/generator/core_document.php:44` |
| RN-016 | El documento completo se conserva en una caché, la misma para todos, y se reduce en cada lectura. Una tarea lo reconstruye cada hora. No se conserva una descripción de las rutas que falló. | Documento (Document) | `classes/local/document_cache.php:45`, `classes/local/document_cache.php:62`, `db/tasks.php:32` |
| RN-017 | Las páginas de administración, el visor y las descargas solo exigen `tool/openapi:manage`. Muestran el documento completo, estén activados los métodos que estén. | Documento (Document), Método de acceso (AccessMethod) | `settings.php:53`, `pages/documentation/download.php:36` |
| RN-018 | La orden no usa la caché y escribe las direcciones relativas al sitio, para que el fichero sea el mismo sea cual sea la dirección del sitio. | Documento (Document) | `classes/local/cli_generator.php:57`, `classes/local/cli_generator.php:91` |
| RN-019 | Un cambio rompe un cliente cuando una petición que era válida puede rechazarse, o cuando a la respuesta puede faltarle algo que prometía. Rompen: una operación o un parámetro que desaparece, un parámetro o un cuerpo de petición que pasa a ser obligatorio, un valor que una petición ya no admite, una clave de la respuesta que desaparece o deja de ser segura, un valor nuevo en una respuesta limitada a una lista de valores, una respuesta que deja de estar limitada a ella, un tipo que admite menos en la petición o da más en la respuesta. | Cambio (Change), Operación (Operation) | `classes/local/document_comparator.php:163`, `classes/local/document_comparator.php:340` |
| RN-020 | Cuando se eliminan los datos de un administrador, sus tokens siguen funcionando y dejan de indicar quién los creó. | Token | `classes/privacy/provider.php:208` |
| RN-021 | El documento es de OpenAPI 3.1. La versión 3.0 es una conversión que dice lo mismo con las palabras de esa versión. | Documento (Document) | `classes/generator/openapi_downgrader.php:52` |

## Ciclos de vida

![Ciclo de vida de un token y de una regla de IP](./entity-states/entity-states.svg)
