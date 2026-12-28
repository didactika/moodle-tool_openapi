---
title: El visor
summary: "Explorar el catálogo y enviar peticiones reales con Try it out."
order: 30
---

**Documentación → Abrir el visor interactivo.**

![La página Documentación con el botón del visor, las descargas y la purga de la caché](asset:es/documentation.png)

1. **Abrir el visor interactivo** abre el visor.
2. **Descargar JSON** y **Descargar YAML** guardan el documento, con un par de botones para cada API.
3. **Purgar la caché del catálogo OpenAPI** hace que la siguiente lectura reconstruya el documento.

Swagger UI, incluido con el plugin, muestra el catálogo del propio sitio. Explora el documento y, con los servicios web
activados, envía peticiones reales.

## Qué necesita

Solo `tool/openapi:manage`. El visor carga el documento por el punto de acceso de administración del plugin, no por
`admin/tool/openapi/openapi.php`, así que funciona con todos los
[métodos de acceso](page:concepts/access-control) desactivados.

La biblioteca se sirve desde `thirdparty/swagger-ui` dentro del plugin. No se descarga nada de una CDN, así que funciona en
un sitio sin salida a Internet.

## Modo de color y pantallas pequeñas

El visor sigue el modo claro u oscuro del sitio y cabe en la pantalla de un teléfono: las tablas anchas se desplazan
solas.

## Encontrar una función

Un sitio estándar expone cerca de 800 operaciones, así que la agrupación es lo que lo hace manejable. Se agrupan por el
plugin que las registró (`mod_quiz`, `tool_dataprivacy`) y las del núcleo por subsistema (`core_user`, `core_course`,
`core_group`). El motivo está en [el documento generado](page:concepts/openapi-document#agrupación).

Todo empieza plegado. Despliegue un grupo y luego una operación para ver sus parámetros, la forma del resultado, las
capacidades que exige y si está obsoleta.

## Try it out

![Una operación abierta en el visor, con el conmutador de API, el botón Authorize y el botón Execute](asset:es/viewer.png)

1. Elija qué muestra el visor: **Clásica**, **API de Moodle** o **Ambas**.
2. Pulse **Authorize** e introduzca el token de servicio web.
3. Abra un grupo y una operación, rellene sus campos y pulse **Execute**.

**Try it out** envía una petición real al punto de acceso REST del sitio. Antes deben cumplirse tres cosas.

**1. Los servicios web de Moodle deben estar activados, con el protocolo REST.** Es configuración de Moodle:
**Administración del sitio → Servidor → Servicios web**. Sin ello, `webservice/rest/server.php` responde un `403` vacío, así
que el visor comprueba la misma condición y avisa antes de pulsar Execute.

**2. Hace falta un token, introducido una vez en Authorize.** Un token de *servicio web* de Moodle, no uno de este plugin:
es una llamada real a la API. Créelo en **Administración del sitio → Servidor → Servicios web → Administrar fichas
(tokens)**.

**3. El usuario del token debe poder llamar a esa función**, mediante un servicio que la incluya.

Swagger UI lo añade a cada petición como `?wstoken=`. No hay campo `wsfunction`: el visor lo toma de la ruta de la
operación. Y `moodlewsrestformat` viene preseleccionado como `json`; sin él Moodle responde en XML.

### Por qué la URL de la petición no es la de la ruta

Cada función se documenta en una ruta propia (`/core_user_get_users`) porque OpenAPI no puede describir una ruta como
cientos de operaciones. Por eso, antes de enviar, el visor reescribe la petición a
`/webservice/rest/server.php?wsfunction=<nombre de la ruta>`, conservando la cadena de consulta. Solo se reescriben las
operaciones, no la descarga del documento.

### Cómo se envía el cuerpo

La codificación de formularios de Swagger UI no es la que lee Moodle: une los elementos de una lista con comas, envía un
objeto como JSON y un booleano como `true`. El visor reconstruye el cuerpo a partir de los valores escritos, con la
sintaxis de corchetes de Moodle: los elementos de una lista pasan a `nombre[0]`, `nombre[1]`; un campo de objeto admite
JSON (`{"ids": [2, 3]}` pasa a `options[ids][0]=2&options[ids][1]=3`); los booleanos se envían como `1`/`0`. Un campo vacío,
o un `null` dentro del JSON, se omite para que Moodle aplique el valor por defecto. Un parámetro que también admite nulo
muestra un cuadro de texto aunque sea booleano: escriba `true`, `false`, `1` o `0`.

### El conmutador RESTful

Cuando está instalado [webservice_restful](https://github.com/catalyst/moodle-webservice_restful) de Catalyst, aparece un
conmutador **REST / RESTful** sobre el catálogo. RESTful carga el documento `?protocol=restful` (véase
[el documento generado](page:concepts/openapi-document#el-protocolo-restful)) y Try it out envía exactamente lo que ese
documento describe: `POST /webservice/restful/server.php/<función>`, el token de Authorize en la cabecera `Authorization` y
el cuerpo como JSON. El protocolo debe estar activado y el usuario del token necesita `webservice/restful:use`.

### El conmutador Clásica / API de Moodle / Ambas

Sobre el catálogo, **Clásica** muestra las funciones de servicios web, **API de Moodle** las rutas del enrutador de
Moodle y **Ambas** las dos juntas, agrupadas por los mismos componentes.

Try it out llama a una ruta como usted: envía la sesión del navegador y, cuando la petición escribe, su clave de sesión
en `X-Moodle-Sesskey`. En Authorize puede introducir en su lugar una clave de API. No se puede iniciar sesión con OAuth2 desde el visor: el plugin no registra ningún cliente. Cada ruta aplica además sus propias comprobaciones: las de preferencias, por ejemplo,
solo alcanzan las preferencias propias (escriba `current` como `{user}`).

## Descargas

La página **Documentación** descarga el documento como JSON o YAML, para cada una de las tres API. Ambas exigen `tool/openapi:manage` y devuelven siempre el catálogo
completo.

## La caché

**Purgar la caché del catálogo OpenAPI** obliga a que la siguiente lectura reconstruya el documento.

Rara vez hace falta: Moodle purga todas las cachés de aplicación al instalar, actualizar o desinstalar un plugin, y una
tarea horaria lo reconstruye. Úselo si ha cambiado registros de funciones a mano.
