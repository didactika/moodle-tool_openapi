---
title: El punto de acceso
summary: "Todos los parámetros y respuestas de openapi.php, con ejemplos."
order: 10
---

```
GET <sitio>/admin/tool/openapi/openapi.php
```

La única URL que gobiernan los [métodos de acceso](page:concepts/access-control). Devuelve el documento OpenAPI y nada más:
es para máquinas, nunca dibuja una página ni redirige a un formulario de acceso.

## Parámetros

| Parámetro | Valores | Por defecto | Significado |
| --- | --- | --- | --- |
| `format` | `json`, `yaml` | `json` | Codificación de la respuesta |
| `version` | `3.1`, `3.0` | `3.1` | Versión de OpenAPI que se emite |
| `service` | Nombre corto de un servicio externo | — | Reducir a un servicio |
| `protocol` | `rest`, `restful` | `rest` | Protocolo de servicio web al que apunta el documento |
| `api` | `classic`, `core`, `all` | `classic` | Funciones de servicios web, rutas del enrutador o ambas |

`version=3.0` existe porque muchas herramientas aún no leen 3.1. Lo que cambia se describe en
[el documento generado](page:concepts/openapi-document#versiones-y-formatos).

`protocol=restful` documenta el protocolo
[webservice_restful](https://github.com/catalyst/moodle-webservice_restful) de Catalyst en lugar del REST del núcleo, véase
[el documento generado](page:concepts/openapi-document#el-protocolo-restful).

`service` se aplica **después** de la autorización y sobre el alcance de quien llama. Nunca sirve para ver más de lo que
permite el alcance.

`api` elige qué se documenta, véase
[el documento generado](page:concepts/openapi-document#las-rutas-del-enrutador-de-moodle). Las rutas no pertenecen a ningún
servicio externo, así que `core` y `all` solo se sirven a quien tiene como alcance el catálogo completo, y no se combinan
con `service`. `protocol` solo se aplica a las operaciones clásicas.

## Autenticación

El primer método activado que acepte la petición:

```console
# Un token emitido por este plugin
curl -H "Authorization: Bearer <token>" '<sitio>/admin/tool/openapi/openapi.php'

# Un token de servicio web de Moodle existente
curl '<sitio>/admin/tool/openapi/openapi.php?wstoken=<token>'

# Una sesión de navegador, para un usuario con la capacidad
```

Una regla de IP no necesita credencial: la petición se autoriza por su procedencia.

## Respuestas

**200** con el documento, como `application/json; charset=utf-8` o `application/yaml; charset=utf-8`.

Los errores son JSON con una sola clave `error`:

| Estado | Cuerpo | Causa |
| --- | --- | --- |
| `400` | `{"error":"invalid_version"}` | `version` no era `3.1` ni `3.0` |
| `400` | `{"error":"invalid_format"}` | `format` no era `json` ni `yaml` |
| `400` | `{"error":"invalid_service"}` | Ningún servicio externo tiene ese nombre corto |
| `400` | `{"error":"invalid_protocol"}` | `protocol` no era `rest` ni `restful` |
| `400` | `{"error":"invalid_api"}` | `api` no era `classic`, `core` ni `all` |
| `400` | `{"error":"service_not_allowed_with_api"}` | `service` junto con `api=core` o `api=all` |
| `403` | `{"error":"api_not_allowed"}` | Autorizado, pero limitado a un servicio o a una lista de funciones y pidiendo `core` o `all` |
| `403` | `{"error":"access_denied"}` | Ningún método activado autorizó la petición |

`access_denied` nunca dice *por qué*. La petición se rechaza antes de mirar `service`, así que tampoco sirve para averiguar
qué servicios existen.

## Ejemplos

Descargar como YAML:

```console
curl -fsS -H "Authorization: Bearer $TOKEN" \
  '<sitio>/admin/tool/openapi/openapi.php?format=yaml' -o openapi.yaml
```

`-f` importa: sin él curl escribe el cuerpo del error en el fichero y termina con 0.

Un solo servicio, para un generador que no necesita todo el catálogo:

```console
curl -fsS -H "Authorization: Bearer $TOKEN" \
  '<sitio>/admin/tool/openapi/openapi.php?service=my_integration&version=3.0'
```

## Tamaño

Un sitio estándar expone cerca de 800 funciones: aproximadamente **11 MB en JSON** o **5,5 MB en YAML**, medidos. Si va a
guardar o comparar el resultado, redúzcalo antes con `service`; véase [automatización](page:guides/automation).

## Coste

Bajo. El documento se construye una vez y se guarda en caché, una tarea horaria la mantiene caliente y una petición es una
lectura de caché y una serialización. La parte cara, inspeccionar todas las funciones, ocurre al fallar la caché, y Moodle
solo la invalida al instalar, actualizar o desinstalar un plugin.

## Descargas desde la administración

La página de Documentación ofrece el mismo documento como descarga. Esa vía **no** la gobiernan los métodos de acceso: exige
`tool/openapi:manage`.
