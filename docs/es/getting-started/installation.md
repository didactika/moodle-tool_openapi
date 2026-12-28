---
title: Instalación
summary: "Requisitos, y cómo instalar, actualizar y desinstalar el plugin."
order: 10
---

## Requisitos

- **Moodle de 4.5 a 5.2.** Para Moodle 5.3, use la rama `main` y sus versiones publicadas.
- **PHP** según lo exija su versión de Moodle. El plugin no añade ningún requisito propio.
- **Una base de datos admitida por Moodle.** La integración continua se ejecuta sobre PostgreSQL y MariaDB.

| Moodle | Rama | Versiones publicadas |
|---|---|---|
| 4.5 a 5.2 | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `main` | `X.Y.Z-m503` |

No se necesitan extensiones de PHP aparte de las de Moodle, ni servicios externos: la biblioteca del visor se entrega con
el plugin en lugar de cargarse desde una CDN.

## Dónde va

```
<moodle>/admin/tool/openapi          Moodle 4.5 y 5.0
<moodle>/public/admin/tool/openapi   Moodle 5.1 y 5.2
```

Moodle 5.1 movió la raíz web a `public/`. Instalarlo en el directorio equivocado produce un plugin que Moodle nunca ve.

## Instalar

**Desde la interfaz de Moodle.** Administración del sitio → Extensiones → Instalar módulos externos, y subir el ZIP de la
versión publicada.

**Desde un ZIP a mano.** Descomprima de modo que el `version.php` del plugin quede en `admin/tool/openapi/version.php` y
visite Administración del sitio → Notificaciones.

**Desde git.**

```console
# Moodle 4.5 y 5.0; en 5.1 y 5.2 el destino es public/admin/tool/openapi.
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-tool_openapi.git admin/tool/openapi
```

Después, Notificaciones, o `php admin/cli/upgrade.php` en el servidor.

## Después de instalar

No queda nada expuesto. Todos los métodos de acceso están desactivados y `admin/tool/openapi/openapi.php` responde `403`
a todos hasta que un administrador active alguno. Véase [control de acceso](page:concepts/access-control).

El plugin añade una tarea programada, **Regenerar el documento del catálogo OpenAPI en caché**, que se ejecuta cada hora.
No es necesaria para que todo funcione bien (un fallo de caché reconstruye el documento en el momento), pero evita que una
petición real pague el coste de inspeccionar varios cientos de funciones.

## Actualizar

El procedimiento habitual de Moodle: reemplazar el directorio y visitar Notificaciones, o ejecutar
`php admin/cli/upgrade.php`.

Las actualizaciones que cambian la base de datos incluyen un paso en `db/upgrade.php`, así que se aplican solas. Moodle
purga todas las cachés de aplicación durante la actualización de un plugin, que es justo cuando `external_functions` puede
haber cambiado, de modo que el catálogo se reconstruye sin intervención.

## Capacidades

Tres, todas a nivel de sistema y concedidas por defecto a `manager` (gestor):

| Capacidad | Concede |
| --- | --- |
| `tool/openapi:manage` | Los conmutadores de los métodos de acceso, las descargas y la purga de la caché; las páginas de administración del plugin |
| `tool/openapi:view` | Leer la documentación de un servicio con una sesión de Moodle |
| `tool/openapi:viewfullcatalog` | Leer el catálogo completo con una sesión de Moodle |

Los administradores del sitio se saltan las comprobaciones de capacidades, como en todo Moodle.

Las páginas del plugin aparecen en la Administración del sitio para quien tenga `tool/openapi:manage`, con o sin
`moodle/site:config`. Están en Extensiones → Herramientas de administración o, para un gestor sin `moodle/site:config`
en Moodle 4.5, directamente en Extensiones. Para que los gestores no entren, quite la capacidad al rol.

## Desinstalar

Administración del sitio → Extensiones → Vista general de extensiones → Desinstalar.

Se eliminan las dos tablas del plugin y, con ellas, todos los tokens y reglas de IP. Los tokens son credenciales: quien
usara uno pierde el acceso de inmediato y, como solo se guardaban resúmenes (hashes), no hay nada que restaurar desde una
copia de la tabla. Los tokens de servicio web de Moodle no se tocan: este plugin nunca los creó.

Las entradas `token_created` y `token_deleted` ya escritas en el registro del sitio permanecen.
