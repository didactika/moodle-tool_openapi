---
title: Compatibilidad
summary: "Las versiones de Moodle de cada línea y cómo pasar de una versión a otra."
order: 50
---

## Versiones

| Plugin | Moodle | Rama | Publicaciones |
|---|---|---|---|
| 2.0.0 | 4.5 a 5.2 | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 2.0.0 | 5.3 | `main` | `X.Y.Z-m503` |

Cada publicación necesita la versión de PHP que necesite su Moodle.

## Desde la 1.0.0

Actualice el plugin como indica la [instalación](page:getting-started/installation#actualizar). Después:

- **Vuelva a generar todos los clientes creados a partir del documento de la 1.0.0.** El token es un esquema de
  seguridad en lugar de un parámetro de cada operación, `wsfunction` ya no es un parámetro, los errores se describen
  dentro de la respuesta `200` y han cambiado varios tipos y campos obligatorios. Las peticiones que recibe Moodle son
  las mismas.
- Las páginas del plugin se abren para quien tenga `tool/openapi:manage`, que los gestores tienen por defecto. Quite la
  capacidad del rol para dejarlos fuera.

## De Moodle 5.2 a 5.3

Sustituya el plugin por una publicación de la línea de 5.3 al actualizar el sitio.
