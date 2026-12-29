---
id: GLO
status: draft
origin: code
sourceOfTruth: code
---

# Glosario

Un término para cada significado, en la interfaz, en el modelo y en estas páginas.

| Término | Significado | Evitar |
| --- | --- | --- |
| Documento | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. | spec |
| Catálogo | Todas las funciones del sitio, antes de reducirlas para un lector. | inventario |
| Operación | Una petición que describe el documento: una función o una ruta de Moodle. | llamada al servicio |
| Método de acceso | Una manera de aceptar a un lector: sesión, dirección, token del plugin o token de servicio web. | puerta |
| Alcance | Lo que puede ver un lector: todo, o algunas funciones. | visibilidad |
| Token del plugin | Una credencial del plugin que solo lee el documento. | clave de API |
| Token de servicio web | Una credencial de Moodle que llama a funciones. El plugin no la crea. | token externo |
| Regla de IP | Una dirección, o un rango, que lee el documento sin credencial. | lista blanca |
| Función de servicio web | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. | función remota |
| Servicio externo | Una lista de funciones con nombre, que guarda Moodle. | lista de servicio |
| API de Moodle | Las rutas del enrutador de Moodle, que no son funciones de servicios web. | API nueva |
| Clásica | La API de las funciones de servicios web. | API antigua |
| Protocolo | Cómo se llama a una función: REST, de Moodle, o RESTful, del plugin `webservice_restful`. | transporte |
| Cambio que rompe | Un cambio tras el cual puede fallar un cliente hecho para el documento anterior. | incompatibilidad |

En el código, un método de acceso es un `access_gate` y el texto de un token del plugin no se guarda nunca, solo su `tokenhash`.
