---
title: Privacidad
summary: "Los datos personales que se guardan y cómo se exportan y suprimen."
order: 20
---

## Qué se guarda

Un solo campo del plugin es un dato personal: `tool_openapi_tokens.createdby`, el administrador que emitió un token.

Nada más. El resumen de un token identifica la integración que lo tiene, no a un usuario de Moodle. Una regla de IP describe
una red. No hay preferencias de usuario ni ficheros.

## Exportación

Una solicitud de acceso devuelve, por cada token que emitió esa persona, su nombre, su restricción de IP si la tiene, cuándo
se emitió y cuándo se usó por última vez.

El token en sí nunca se exporta. Es una credencial viva, y un archivo de exportación es un fichero que sale del sitio.

## Supresión

Una solicitud de supresión aprobada pone `createdby` a 0. El token sigue funcionando.

Es deliberado, y es el único punto en que el plugin trata una tabla como algo distinto del contenido propio del usuario. Un
token es infraestructura del sitio: alguna integración se autentica con él ahora mismo, sin relación con quien pulsó el botón
de crear. El núcleo llega a la misma conclusión con `external_tokens`; poner el campo a 0 va un paso más allá y elimina
además el dato personal.

Un administrador que quiera eliminar la credencial la borra desde la página de Tokens. Es un acto aparte y queda registrado.

## Registros

Crear y borrar un token lanza un evento (`\tool_openapi\event\token_created`, `\tool_openapi\event\token_deleted`) que Moodle
guarda en el registro del sitio con el usuario que actuó. Ningún evento lleva el token ni su resumen.
