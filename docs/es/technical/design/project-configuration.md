---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Configuración del proyecto

| Elemento de configuración | Valor |
| --- | --- |
| Lenguaje | PHP 8.1 o posterior, JavaScript |
| Framework | Moodle 4.5 a 5.2 (`version.php:32`) |
| Persistencia | Base de datos de Moodle, tablas en `db/install.xml`; cachés en `db/caches.php` |
| Pruebas | PHPUnit |
| Construcción y ejecución | Scripts: la construcción de JavaScript de Moodle. Se explica en [Desarrollo](page:guides/developers/development) |
| Integración continua | `.github/workflows/ci.yml` |

## Ajustes del sitio

| Ajuste | Valor inicial | Qué hace | Ubicación |
| --- | --- | --- | --- |
| `enablesessiongate` | Desactivado | Acepta una sesión de Moodle con la capacidad necesaria. | `classes/access/session_gate.php:49` |
| `enableipgate` | Desactivado | Acepta las direcciones de las reglas de IP. | `classes/access/ip_gate.php:43` |
| `enabletokengate` | Desactivado | Acepta los tokens del plugin. | `classes/access/token_gate.php:38` |
| `enablewstokengate` | Desactivado | Acepta los tokens de servicio web de Moodle. | `classes/access/wstoken_gate.php:47` |

Se cambian en **Control de acceso** y se explican en [Control de acceso](page:concepts/access-control).

## Variables de entorno

Ninguna: el plugin solo lee la configuración de Moodle.
