---
title: Tokens
summary: "Emitir, restringir y borrar tokens del plugin."
order: 10
---

Un token emitido por este plugin autoriza a leer el documento OpenAPI y nada más. No es un token de servicio web de Moodle:
no puede llamar a ninguna función. Si quiere una integración que lea la documentación y además llame a la API, véase
[token de servicio web existente](page:concepts/access-control#token-de-servicio-web-existente): una credencial es mejor
que dos.

**Dónde:** Control de acceso → la rueda dentada de *Token del plugin*.

![La lista de tokens con el botón Crear token y el icono para eliminar un token](asset:es/tokens.png)

1. Pulse **Crear token** para emitir uno.
2. Pulse la papelera de la fila de un token para borrarlo y confírmelo.

## Emitir uno

**Crear token** pide un nombre y dos restricciones opcionales. El nombre es para usted: le dice dentro de seis meses a qué
integración pertenece. El registro del sitio identifica el token por su id, no por su nombre.

El token se muestra **una sola vez**, justo tras crearlo, en la página de la lista. Solo se guarda un resumen SHA-256:

- Nadie puede recuperarlo después, ni otro administrador ni quien tenga acceso a la base de datos.
- Recargar la página no lo vuelve a mostrar. Se guarda cinco minutos en una caché de sesión y se descarta la primera vez que
  se muestra.
- Perderlo significa emitir uno nuevo y borrar el antiguo.

![El formulario Crear token con un nombre, las dos restricciones y un rango de IP](asset:es/tokens-create.png)

1. Escriba un **Nombre**.
2. Deje **Restringir a servicios web concretos** sin marcar para todo el catálogo, o márquelo y elija las funciones.
3. Marque **Permitir solo peticiones desde determinadas direcciones IP** si el token solo debe servir desde algunas direcciones.
4. Escriba la **Dirección IP o rango CIDR**.
5. Pulse **Crear token** y copie el token en la página siguiente.

## Usar uno

```console
curl -H "Authorization: Bearer <token>" \
  '<sitio>/admin/tool/openapi/openapi.php'
```

En la cabecera, nunca como parámetro de consulta. La cadena de consulta queda en los registros del servidor web, en los
proxies y en el historial. El plugin solo lee la cabecera.

## Restringir lo que ve

**Restringir a servicios web concretos**: desactivado por defecto, es decir, todo el catálogo. Activado, aparece un
selector con búsqueda de todas las funciones del sitio y el token solo ve las elegidas.

**Permitir solo peticiones desde determinadas direcciones IP**: desactivado por defecto. Activado, admite una dirección
(`192.0.2.1`) o un rango CIDR (`192.0.2.0/24`), varios separados por comas. La comprobación es `address_in_subnet()`, la
misma que usa el núcleo para los tokens de servicio web.

Ambas restricciones son por token. Un token que no pasa la comprobación de IP se rechaza igual que uno desconocido:
`403 access_denied`, sin indicar que el token era válido.

## Qué queda registrado

La lista muestra el nombre, el alcance, la restricción de IP, la fecha de creación y el último uso de cada token.
`Último uso` se escribe en cada autorización correcta.

## Borrar uno

El borrado es real: la fila se elimina, no se marca. Es deliberado y coincide con lo que hace el núcleo con sus tokens.

Quien lo usara pierde el acceso de inmediato y no se puede deshacer.

El rastro duradero está en el registro del sitio. El plugin lanza `\tool_openapi\event\token_created` y
`\tool_openapi\event\token_deleted`, visibles en **Administración del sitio → Informes → Registros** con el usuario que
actuó. Ningún evento lleva el token ni su resumen.

## Privacidad

El único dato personal de un token es quién lo emitió. Lo que eso supone ante una solicitud de acceso o de supresión está
en [privacidad](page:reference/privacy).
