---
title: Resolución de problemas
summary: "Fallos que parecen errores del plugin y no lo son."
order: 50
---

Cada uno con la comprobación que lo distingue.

## El punto de acceso responde `403 {"error":"access_denied"}`

Por diseño el cuerpo nunca dice por qué, así que revise las causas en orden.

**¿Hay algún método activado?** Control de acceso muestra los cuatro conmutadores. En una instalación nueva están todos
desactivados.

**¿Es el correcto?** Un token `Bearer` necesita *Token del plugin*; un `?wstoken=` necesita *Token de servicio web
existente*; una sesión de navegador necesita *Sesión de Moodle*.

**¿Llega la cabecera a PHP?** Con Apache y PHP-FPM o CGI, Apache no pasa `Authorization` salvo que se le indique:

```apache
CGIPassAuth On
# o, en configuraciones antiguas
SetEnvIf Authorization "(.*)" HTTP_AUTHORIZATION=$1
```

Con mod_php llega sola. Pruebe con `?wstoken=`: si funciona y `Bearer` no, esta es la causa.

**¿Tiene el token una restricción de IP?** Un token restringido se rechaza desde cualquier otro sitio. Revise su fila en la
página de Tokens.

**¿Sesión con solo `tool/openapi:view`?** Esa capacidad solo autoriza una petición que además nombre un servicio:
`?service=<nombre corto>`. `tool/openapi:viewfullcatalog` no lo exige.

## El punto de acceso responde `403 {"error":"api_not_allowed"}`

La credencial es válida pero está limitada a un servicio o a una lista de funciones, y la petición pide `api=core` o
`api=all`. Las rutas del enrutador no pertenecen a ningún servicio externo: use un token o una regla de IP sin
restricción, o una sesión con `tool/openapi:viewfullcatalog`.

## Try it out devuelve `403` con el cuerpo vacío

No es este plugin. `webservice/rest/server.php` responde un `403` vacío cuando los servicios web o el protocolo REST están
desactivados:

```php
if (!webservice_protocol_is_enabled('rest')) {
    header("HTTP/1.0 403 Forbidden");
    ...
    die;
}
```

Actívelos en **Administración del sitio → Servidor → Servicios web**. El visor avisa antes de pulsar Execute.

Para reproducirlo fuera del navegador:

```console
curl -i '<sitio>/webservice/rest/server.php?wstoken=X&wsfunction=core_webservice_get_site_info&moodlewsrestformat=json'
```

Un `403` vacío confirma que el protocolo está desactivado.

## Try it out devuelve una excepción de Moodle con HTTP 200

Así informa Moodle de los errores de servicio web: estado 200 y cuerpo `{"exception":…,"errorcode":…,"message":…}`. Lea
`errorcode`. `invalidtoken` significa que el token no es un token de servicio web de Moodle: uno emitido por este plugin no
sirve aquí.

## Un fichero descargado es una página de error en HTML

Casi siempre falta `-f` en curl.

## Los conmutadores de acceso no hacen nada

Compruebe que se cargó JavaScript. Si la página venía de una caché antigua tras actualizar, purgue las cachés:
**Administración del sitio → Desarrollo → Purgar cachés**, o `php admin/cli/purge_caches.php`.

## El visor está en blanco

Abra la consola del navegador. Un error de sintaxis dentro del paquete de Swagger UI significa que el fichero se altera en
tránsito, normalmente por un proxy u optimizador que minimiza un paquete ya minimizado.

`Failed to load API definition` con un error de descarga nombra la URL que no pudo leer; es el punto de descarga solo para
administradores del plugin, así que la causa es de sesión o de capacidad.

## Falta una función en el catálogo

**¿Está instalado y activado el plugin que la registra?** El catálogo enumera lo que hay en `external_functions`.

**¿Se instaló después de guardar el catálogo en caché?** Moodle purga las cachés al instalar, actualizar y desinstalar
plugins. Si cambió registros a mano, use **Purgar la caché del catálogo OpenAPI** en la página de Documentación.

**¿Es una que Moodle no puede inspeccionar?** Se omite para que un registro roto no tumbe el catálogo y aparece en
`x-moodle-skipped-functions`.

**¿Su alcance es más estrecho de lo que cree?** Un token o regla de IP restringidos devuelven solo esas funciones.

## Un generador rechaza la salida de `?version=3.0`

Infórmelo, pero antes compruebe si el generador lee un campo que 3.0 no puede expresar. La rebaja reescribe lo que tiene
equivalente en 3.0 (`type: [X, "null"]` pasa a `nullable: true`, `const` pasa a un `enum` de un elemento) y deja el resto
como está.
