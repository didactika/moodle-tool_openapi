---
title: El documento generado
summary: "Qué contiene el documento y por qué tiene esa forma."
order: 20
---

El documento se construye a partir de `external_functions`, el registro de funciones de servicio web del propio sitio,
inspeccionando cada una con `external_api::external_function_info()`. Describe lo que el sitio tiene instalado: un plugin
que añade funciones añade operaciones, y uno desinstalado las quita.

## Una ruta por función

Moodle tiene un único punto de acceso REST, `/webservice/rest/server.php`, y elige la función con el parámetro
`wsfunction`. OpenAPI no puede expresarlo: una ruta y un método identifican una sola operación, así que cientos de
funciones no pueden compartir ruta.

Por eso cada función tiene una ruta sintética con su nombre:

```
POST /core_course_get_courses
```

Es una comodidad de la documentación, no una URL que exista. Cada operación lo dice en tres sitios: en su `description`,
en la extensión `x-moodle-real-endpoint` y en la propia ruta, cuyo último segmento es siempre el valor de `wsfunction`:
`/core_user_get_users` es `server.php?wsfunction=core_user_get_users`. Por eso `wsfunction` no se declara como parámetro.
Un cliente traduce la ruta al punto de acceso real del mismo modo; el visor lo hace en Try it out.

## Forma de la petición

Siempre `POST`: el protocolo REST de Moodle lo acepta para todas las funciones, lean o escriban.

Los parámetros que van en la cadena de consulta:

| Parámetro | Notas |
| --- | --- |
| `wstoken` | Obligatorio. Un token de servicio web de Moodle, declarado como esquema de seguridad `wstoken` (`apiKey` en la consulta) en vez de parámetro. |
| `wsfunction` | Obligatorio y no declarado: es el último segmento de la ruta de la operación. |
| `moodlewsrestformat` | Obligatorio, solo `json`. Moodle responde en XML si se omite, y todos los esquemas de respuesta son JSON. |

Los argumentos de la función van en el cuerpo como `application/x-www-form-urlencoded`. No como JSON: `parse_request()` en
`webservice/rest/locallib.php` combina `$_GET` y `$_POST` y nunca lee un cuerpo JSON, y PHP solo rellena `$_POST` con
peticiones de formulario y multipart.

Las listas y los objetos se anidan con la sintaxis de corchetes de PHP (`courseids[0]=2`, `users[0][username]=jdoe`), los
booleanos se envían como `0`/`1` y una clave que la función no declara se rechaza. Ningún estilo de codificación de OpenAPI
lo expresa, así que lo dice la descripción del cuerpo, con `x-moodle-encoding: php-brackets`.

Los tipos siguen lo que de verdad produce la limpieza de Moodle: `PARAM_RAW` en una respuesta es
`string | number | boolean` (se devuelve sin limpiar), las URL son `uri-reference` y los correos no llevan `format` (ambos
quedan en `''` si no son válidos), un valor por defecto se documenta como el que Moodle usa, y un escalar `VALUE_DEFAULT`
de una respuesta es `required`, porque Moodle lo rellena.

## Agrupación

Las operaciones llevan etiquetas para que un visor las agrupe. Una función registrada por un plugin lleva la del plugin
(`mod_quiz`, `tool_dataprivacy`). Las del núcleo no pueden: las cerca de 400 están registradas bajo el único componente
`moodle`, lo que lo convertiría en un grupo inmanejable.

Sus nombres llevan la agrupación que su componente no lleva, así que una función del núcleo se etiqueta con el subsistema
de su nombre: `core_user_get_users` pasa a `core_user`. El subsistema se resuelve contra
`core_component::get_core_subsystems()` en lugar de adivinarlo partiendo por guiones bajos: `core_courseformat_*` no debe
caer en `core_course` (gana el subsistema más largo) y `core_get_string` no debe inventar un grupo `core_get` (sin
coincidencia se etiqueta como `core`).

Todas las etiquetas usadas se declaran además en la raíz del documento, en orden alfabético. Un documento reducido con
`?service=` o por el alcance de quien llama declara solo las etiquetas que usan sus operaciones.

## Respuestas

Cada operación documenta la forma real de su resultado, a partir de `returns_desc`, dentro de la respuesta `200` como
`anyOf` de esa forma o `WebserviceError`: el servidor REST de Moodle responde a todo error (token no válido, falta de
capacidad, parámetro no válido) con HTTP 200 y este cuerpo:

```json
{"exception": "...", "errorcode": "...", "message": "...", "debuginfo": "..."}
```

Una estructura cuyas claves son todas opcionales puede venir vacía, y entonces Moodle la escribe como `[]`, no como `{}`.
Por eso su esquema es `["object", "array"]` con `maxItems: 0` (un `anyOf` en 3.0).

`errorcode` solo aparece si la excepción tiene uno, y `debuginfo` solo con la depuración activada. Una función sin valor de
retorno responde el literal `null`. La única respuesta distinta de 200, `403`, es que los servicios web o REST están
desactivados.

Los elementos de aviso y de fichero del núcleo se comparten como `#/components/schemas/Warning` y `File` cuando una función
los usa sin cambios; la que personaliza sus descripciones conserva su esquema.

Una función cuyo esquema no tiene propiedades se emite con `{}`, un objeto vacío, no `[]`.

## Versiones y formatos

`?version=3.0` rebaja el documento: el `const` de 3.1 pasa a un `enum` de un elemento, `[X, "null"]` pasa a `X` con
`nullable: true`, varios tipos pasan a un `anyOf` (la rama de lista con `items` vacío) y una respuesta solo nula pasa a un
`enum: [null]` anulable. `?format=yaml` emite YAML en vez de JSON.

## El protocolo restful

El protocolo REST del núcleo tiene una URL para todas las funciones y un cuerpo de formulario con corchetes de PHP, que
ningún cliente generado produce por sí solo. Con
[webservice_restful](https://github.com/catalyst/moodle-webservice_restful) de Catalyst instalado y activado
(*Administración del sitio > Servidor > Servicios web > Administrar protocolos*), `?protocol=restful` documenta ese
protocolo, y un cliente generado funciona tal cual:

- `servers` es `<sitio>/webservice/restful/server.php`, así que cada ruta es la URL real de su función;
- el token es un `apiKey` en la cabecera `Authorization` (solo o como `Bearer <token>`); su usuario necesita además
  `webservice/restful:use`;
- el cuerpo es `application/json`, con el mismo esquema;
- `moodlewsrestformat` desaparece. Envíe `Accept: application/json`: sin él la respuesta es XML;
- los errores son un `WebserviceError` con `400`, o `401` sin cabecera `Authorization`, y `200` es solo el resultado.

Dos respuestas no se documentan por operación: el `403` vacío cuando los servicios web o el protocolo están desactivados, y
un valor de retorno que Moodle no consigue validar, que sigue llegando como `200` con un cuerpo de error.
webservice_restful declara compatibilidad con Moodle 4.2 a 4.5; este documento se escribió a partir de su código y se
comprobó en Moodle 5.3. El visor sigue llamando al protocolo REST del núcleo.

## Las rutas del enrutador de Moodle

Desde la 4.5 Moodle tiene además un enrutador con sus propias rutas y su propia descripción OpenAPI. `api=core` y
`api=all` toman esa descripción del generador del núcleo, en el servidor, y conservan lo que declara. Se ajustan dos
cosas de sus esquemas que no son OpenAPI válido: un tipo que es el nombre de una clase PHP (Moodle 5.3) pasa a `object`
y, en 3.0, la lista `examples` de un esquema pasa a ser su primer `example`.

- Cada ruta del núcleo en `api=all` declara sus propios `servers`, la base del enrutador (`/api/rest/v2`, bajo `/r.php`
  cuando el servidor web no la redirige), y cada operación del núcleo su propio `security`, tal como lo declara el núcleo:
  la cookie de sesión y una clave de API, y OAuth2 cuando la versión de Moodle lo tiene.
- Un componente del núcleo cuyo nombre ya usa otro distinto de la parte clásica recibe el sufijo `_moodleapi`.
- `x-moodle-replaced-by` marca `core_user_get_user_preferences` y `core_user_set_user_preferences`, que el propio
  JavaScript del núcleo sustituyó por las rutas de preferencias. Esas rutas solo alcanzan las preferencias de quien hace
  la petición, como dice el campo `limitation` de la extensión.
- Las funciones de servicios web obsoletas llevan `deprecated: true`, como en el documento clásico.
- Si el generador del núcleo no existe o falla, se sirve el resto del documento y `x-moodle-skipped-apis` incluye `core`.

## Extensiones

Cada operación lleva algunos campos `x-moodle-*` sin equivalente en OpenAPI:

| Extensión | Significado |
| --- | --- |
| `x-moodle-real-endpoint` | La URL a la que va de verdad la petición |
| `x-moodle-capabilities` | Capacidades que exige la función |
| `x-moodle-ajax-allowed` | Si la función puede llamarse desde AJAX |

En la raíz del documento, `x-moodle-skipped-functions` enumera las funciones que no se pudieron inspeccionar, si las hay.

## Funciones que no se pueden inspeccionar

Un sitio puede tener una función instalada cuya clase no carga, por un registro roto de otro plugin. Inspeccionarla lanza
una excepción, y una sola función así no debe tumbar todo el catálogo: se omite, se construye el resto y su nombre aparece
en `x-moodle-skipped-functions`.
