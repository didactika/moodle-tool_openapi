---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisiones e ideas descartadas

## Decisiones

| ID | Fecha | Decisión | Motivo |
| --- | --- | --- | --- |
| DEC-001 | 2026-08-11 | Los cuatro métodos de acceso son independientes y basta con que acepte uno. | Una persona, un servidor y una integración se identifican de maneras distintas, y un sitio activa solo lo que necesita. |
| DEC-002 | 2026-08-12 | El documento se construye y se conserva entero, y se reduce en cada lectura. | Una caché sirve a todos los lectores, y nada de lo conservado depende de quién pide. |
| DEC-003 | 2026-08-12 | Un token se elimina, no se marca como revocado. | Lo que debe perdurar es la constancia de quién lo eliminó, y eso está en el registro. |
| DEC-004 | 2026-08-12 | Swagger UI viene con el plugin. | El visor funciona en un sitio sin salida a Internet. |
| DEC-005 | 2026-10-12 | Los errores de una función se describen en la respuesta `200`. | Así los da el protocolo REST de Moodle. |
| DEC-006 | 2026-10-13 | El protocolo RESTful es una conversión del documento del protocolo REST. | Las funciones se leen una vez y los dos documentos dicen lo mismo de ellas. |
| DEC-007 | 2026-10-13 | El token de servicio web es un esquema de seguridad, no un parámetro de cada operación. | El visor lo pide una vez, y un cliente generado lo toma como su credencial. |
| DEC-008 | 2026-12-28 | Las rutas de la API de Moodle se toman de la descripción que hace Moodle de ellas. | Moodle ya las describe en OpenAPI; el plugin une ambas sin volver a escribirlas. |
| DEC-009 | 2026-12-28 | Las páginas de administración se abren con `tool/openapi:manage`, sin `moodle/site:config`. | Los gestores tienen esa capacidad desde el principio y no podían llegar a las páginas. |

## Descartadas

| Idea | Por qué se descartó |
| --- | --- |
| Aceptar el token del plugin en la dirección. | Las direcciones se quedan en los registros de los servidores y en el historial de los navegadores. |
| Pedir `wsfunction` como parámetro de cada operación. | Su valor es siempre el nombre de la ruta, así que pedía algo ya sabido. |
| Dejar fuera sin decirlo una función que no se puede describir. | El documento parecía completo y no lo estaba; ahora las enumera. |
