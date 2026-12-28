---
title: Desarrollo
summary: "Ejecutar las comprobaciones de la integración continua y orientarse en el código."
order: 45
---

## Ejecutar las comprobaciones

```console
composer create-project -n --no-dev --prefer-dist moodlehq/moodle-plugin-ci ci ^4
```

`.github/workflows/ci.yml` es la secuencia de referencia: `phplint`, `phpmd`, `phpcs`, `phpdoc`, `validate`, `savepoints`,
`mustache`, `grunt`, `phpunit` y `behat`.

Dos pasos que conviene conocer:

- **`phpcs --max-warnings 0`.** Las advertencias hacen fallar la compilación, y una es el orden alfabético de las cadenas.
  phpcs termina con 0 aunque queden advertencias: mire el resumen.
- **`grunt --max-lint-warnings 0`.** Todo `amd/src` debe pasar la configuración de eslint de Moodle.

## La matriz de pruebas

Se construye a partir de `$plugin->supported` en `version.php`, el único sitio donde el repositorio declara las versiones de
Moodle. La correspondencia con PHP está en una tabla de `ci.yml`; una versión sin fila allí hace fallar la compilación.

## Cuándo se ejecuta

En las solicitudes de cambios y a petición manual, no en cada envío: `CI complete` es la comprobación obligatoria en las
ramas protegidas. En un envío se ejecuta `release.yml`, que decide si `version.php` cambió lo bastante para publicar.

## Trabajar en Windows

`core.autocrlf=true` convierte a CRLF, lo que produce fallos que parecen reales (phpcs y `linebreak-style` de eslint).
`git diff --numstat` los distingue. Normalice antes de revisar:

```console
sed -i 's/\r$//' <fichero>
```

Los ficheros de terceros de `thirdparty/` están marcados `-text` en `.gitattributes`.

## Reconstruir los módulos AMD

`amd/build/*.min.js` se confirma en el repositorio y debe coincidir con lo que produce grunt. Reconstrúyalo desde un
Moodle con el plugin puesto:

```console
# public/admin/tool/openapi en Moodle 5.1 y 5.2.
npx grunt amd --root=admin/tool/openapi
```

## Añadir una cadena de idioma

`lang/en/tool_openapi.php` es el origen. El plugin lleva además español, portugués, italiano y francés; una cadena añadida al
inglés y no a esos los deja incompletos sin que nada avise. El ZIP publicado solo lleva el inglés. Mantenga los cuatro al
día y todos ordenados alfabéticamente.

Los demás idiomas pertenecen al sistema de traducción de Moodle (AMOS) una vez publicado el plugin.

## Organización

| Ruta | Qué contiene |
| --- | --- |
| `classes/access/` | Los cuatro métodos, el alcance que devuelven y quien los combina |
| `classes/generator/` | La conversión de `external_functions` en el documento |
| `classes/local/` | La caché del documento, el generador de línea de órdenes y otras ayudas |
| `classes/output/` | Un renderable por página |
| `cli/` | `generate.php`, `compare.php` |
| `amd/` | Los conmutadores de acceso y el visor |
| `classes/privacy/` | El proveedor de privacidad |
| `pages/` | Páginas de administración, por función |
| `templates/` | Mustache, reflejando `pages/` |
| `thirdparty/` | Swagger UI incluido, declarado en `thirdpartylibs.xml` |

`openapi.php` está en la raíz del plugin, como `webservice/rest/server.php` en Moodle.

## Convenciones

Conventional Commits. Código, comentarios y documentación original en inglés.
