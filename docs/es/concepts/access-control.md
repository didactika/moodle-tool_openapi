---
title: Control de acceso
summary: "Los cuatro métodos que deciden quién puede leer el documento, y cuánto."
order: 10
---

Cuatro métodos independientes deciden quién puede leer el documento OpenAPI. Se combinan con O: una petición se autoriza
si **cualquier método activado** la acepta, y se rechaza si ninguno lo hace. Sin ninguno activado, que es como se instala
el plugin, se rechaza todo.

Gobiernan **una sola URL**:

```
<sitio>/admin/tool/openapi/openapi.php
```

Las páginas propias del plugin (el visor, las descargas, estos ajustes) responden a la capacidad `tool/openapi:manage`,
así que un administrador siempre llega al catálogo con todos los métodos desactivados. La página de control de acceso lo
dice arriba, con la dirección del sitio.

Cada método responde además a otra pregunta: *cuánto* del catálogo recibe quien llama. Eso es el alcance.

## Sesión de Moodle

Autoriza a un usuario identificado y que no sea invitado mediante la sesión de navegador que ya tiene. Sirve para que los
desarrolladores del sitio lean el catálogo sin emitirles una credencial.

Dos capacidades, ambas en el contexto de sistema:

- `tool/openapi:viewfullcatalog` concede el catálogo completo.
- `tool/openapi:view` concede un servicio cada vez y **solo** con `?service=<nombre corto>` en la petición: sin él no hay
  nada que autorizar, porque una capacidad es un booleano y no puede llevar una lista de funciones como un token o una
  regla de IP. Una petición que nombra un servicio inexistente se rechaza, no se responde vacía.

No hay nada que configurar aquí más allá de las capacidades, por eso el método no tiene rueda dentada: asígnelas en
**Administración del sitio → Usuarios → Permisos → Definir roles**.

## Dirección IP

Autoriza una petición procedente de una dirección que coincide con una regla de IP activada, sin ninguna credencial.
Pensado para un servidor de una red que usted controla.

Una regla es una dirección (`192.0.2.1`) o un rango CIDR (`192.0.2.0/24`), varios por regla separados por comas. La
coincidencia usa `address_in_subnet()`, la misma función que Moodle emplea para las restricciones de IP de los tokens de
servicio web.

Alcance: cada regla puede limitarse a una lista de funciones o dejarse sin restricción.

> Cualquiera que llegue al sitio desde una dirección de la lista queda autorizado. No incluya una dirección que no
> controle, ni una dirección de salida compartida como la pasarela NAT de una oficina, salvo que acepte que entra todo el
> que está detrás.

Gestión de reglas: [reglas de IP](page:guides/ip-rules).

## Token del plugin

Autoriza una petición con `Authorization: Bearer <token>`, donde el token se emitió en la página de Tokens del plugin.

Solo se guarda un resumen SHA-256, así que el texto plano se muestra exactamente una vez, justo tras crearlo, y no se
puede recuperar. Perderlo significa emitir otro.

Un token puede limitarse a una lista de funciones y, de forma independiente, a una dirección o rango CIDR, igual que un
token de servicio web de Moodle.

Borrar un token elimina la fila por completo: no queda un estado de revocado. El rastro duradero está en el registro del
sitio: el plugin registra los eventos `token_created` y `token_deleted`, ninguno de los cuales lleva el token ni su
resumen.

Cómo emitirlos y restringirlos: [tokens](page:guides/tokens).

## Token de servicio web existente

Autoriza una petición con un token que el sitio ya emitió para sus servicios web, de modo que una integración que ya tiene
uno no necesita un segundo secreto solo para leer la documentación. Se envía como `?wstoken=<token>`, igual que en el
punto de acceso REST de Moodle, no como cabecera `Bearer`, que es la de los tokens de este plugin.

El token, su usuario y su servicio deben cumplir todas las condiciones que Moodle comprueba en ellos al usar el token.

Alcance: siempre exactamente las funciones del servicio de ese token, calculadas en el momento a partir de
`external_services_functions`. Nunca el catálogo completo, ni siquiera con el token de un administrador.

Aquí solo se comprueban esas dos condiciones. Al llamar a una función, Moodle comprueba además la restricción de
direcciones del token, el estado de su usuario y las condiciones de su servicio. Un token que Moodle rechazaría por una de
esas razones puede leer igualmente la documentación.

Los tokens se crean y revocan en la página propia de Moodle (**Administración del sitio → Servidor → Servicios web →
Administrar fichas (tokens)**), que es adonde lleva la rueda dentada de este método.

## Alcances y el parámetro `service`

`?service=<nombre corto>` reduce el documento a un servicio externo. Se aplica *después* de la autorización y sobre el
alcance de quien llama: pedir un servicio que su alcance excluye devuelve la intersección, que puede estar vacía. Nunca
sirve para ver más de lo que permite el alcance.

Una petición no autorizada se rechaza antes de mirar el servicio, así que quien no está autorizado no puede usar el error
para averiguar qué servicios existen.
