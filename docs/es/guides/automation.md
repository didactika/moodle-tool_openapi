---
title: Automatización
summary: "Obtener el documento desde un pipeline o desde la línea de órdenes."
order: 40
---

Obtener el documento desde un pipeline: guardar una instantánea en el control de versiones, generar clientes o comprobar que
una actualización no cambió la API sin avisar.

## Descargarlo

Emita un [token](page:guides/tokens), guárdelo como secreto del pipeline y:

```console
curl -fsS \
  -H "Authorization: Bearer $OPENAPI_TOKEN" \
  "$MOODLE_URL/admin/tool/openapi/openapi.php?format=yaml" \
  -o openapi.yaml
```

`-f` no es opcional en un pipeline: sin él, curl escribe el cuerpo del error en el fichero y termina con 0.

Un ejemplo programado:

```yaml
on:
  schedule:
    - cron: '0 3 * * *'
  workflow_dispatch:

jobs:
  snapshot:
    runs-on: ubuntu-latest
    steps:
      - uses: actions/checkout@v5
      - run: |
          curl -fsS -H "Authorization: Bearer ${{ secrets.OPENAPI_TOKEN }}" \
            "${{ vars.MOODLE_URL }}/admin/tool/openapi/openapi.php?format=yaml" \
            -o spec/openapi.yaml
      - run: git diff --exit-code spec/openapi.yaml
```

## Desde la línea de órdenes

En la máquina que ejecuta el sitio (o un contenedor suyo), sin HTTP ni token:

```console
php admin/tool/openapi/cli/generate.php --service=<nombre corto> --protocol=restful --output=openapi.json
```

| Opción | Por defecto | |
| --- | --- | --- |
| `--service=<nombre corto>` | todo el catálogo | Solo las funciones de ese servicio externo, como `?service=` |
| `--protocol=rest\|restful` | `rest` | Como `?protocol=` |
| `--api=classic\|core\|all` | `classic` | Como `?api=`; `core` y `all` no se combinan con `--service` |
| `--output=<fichero>` | salida estándar | Dónde escribir el JSON |

El documento es el que `openapi.php` daría a quien llama sin restricciones, construido de nuevo en lugar de leído de la
caché, en JSON OpenAPI 3.1 con la misma codificación más un salto de línea final. Una diferencia: la URL del servidor es
relativa al sitio (`/` para REST, `/webservice/restful/server.php` para RESTful), porque el `wwwroot` que ve una ejecución
por línea de órdenes a menudo no es la URL que usan los clientes. Un servicio o protocolo desconocido imprime el motivo en la
salida de error y termina con un código distinto de cero.

## Comparar dos documentos

```console
php admin/tool/openapi/cli/compare.php --from=antes.json --to=despues.json --format=markdown
```

Lee dos documentos JSON generados por este plugin, ambos 3.1 o ambos 3.0, y enumera lo que notaría un cliente hecho contra
el primero: operaciones eliminadas o nuevas; parámetros y campos del cuerpo eliminados o que pasan a ser obligatorios; cuerpos que pasan a ser obligatorios;
tipos cambiados; claves de respuesta que dejan de estar garantizadas, y valores de enumeración perdidos, o nuevos en una respuesta. Cada cambio se
marca como incompatible o no según su sentido: una petición se rompe cuando el servidor admite menos o exige más, una
respuesta cuando el cliente puede recibir algo que no se le prometió.

| Opción | Por defecto | |
| --- | --- | --- |
| `--format=text\|json\|markdown` | `text` | Formato del informe |
| `--fail-on=breaking\|any\|none` | `breaking` | Qué hace que el código de salida sea `1` |

El código de salida es `0` si no hay nada por lo que fallar, `1` si lo hay y `2` si la entrada no es válida. No se
comparan resúmenes, descripciones, capacidades ni requisitos de seguridad.

## Tres cosas que sorprenden

**Tamaño.** El catálogo completo ocupa unos 11 MB en JSON o 5,5 MB en YAML. Redúzcalo con `?service=<nombre corto>` o
publíquelo como fichero adjunto de una versión en vez de confirmarlo en el repositorio.

**Diferencias sin significado.** `info.version` es la versión de Moodle, así que toda actualización del sitio reescribe el
fichero. Normalice ese campo antes de comparar.

**La generación no es estable byte a byte.** Al menos una función del núcleo declara como valor por defecto una llamada a
`time()`. Compare una copia normalizada.

## Qué hacer con él

- **Validar:** `redocly lint openapi.yaml` o `spectral lint openapi.yaml`.
- **Generar un cliente:** `openapi-generator-cli generate -i openapi.yaml -g <lenguaje>`.
- **Vigilar la API:** confirme una copia normalizada y que la solicitud de cambios muestre lo que añadió o quitó una
  actualización.

Un cliente generado a partir del documento por defecto no puede llamar a Moodle tal cual: el protocolo REST del núcleo quiere
una sola URL y un cuerpo de formulario con corchetes de PHP. Con `webservice_restful` instalado, genere a partir de
`?protocol=restful`, véase [el documento generado](page:concepts/openapi-document#el-protocolo-restful).

Si un generador rechaza el documento, pruebe primero `?version=3.0`.

## Generar sin un sitio en marcha

El catálogo no se deduce del código fuente: `external_functions` es una tabla de la base de datos, rellenada al instalar y
actualizada al actualizar.

Lo que sí puede hacer es instalar Moodle dentro del trabajo y desecharlo: `admin/cli/install_database.php` contra un
contenedor de servicio tarda un par de minutos.

Dos límites. El plugin declara Moodle 4.5 como mínimo, y una instalación nueva expone el núcleo y los plugins que Moodle
incluye; el catálogo de un sitio concreto viene de ese sitio.
