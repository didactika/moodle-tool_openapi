---
id: UC-002
name: changeAccessMethod
title: Activar o desactivar un método de acceso
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Activar o desactivar un método de acceso — realización del diseño

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeAccessMethod/README.md) | [Análisis](../../../analysis/use-cases/changeAccessMethod/README.md) | **Diseño** | [Implementación](../../../implementation/use-cases/changeAccessMethod/README.md) | [Pruebas](../../../implementation/use-cases/changeAccessMethod/README.md#pruebas) |

Análisis: [README](../../../analysis/use-cases/changeAccessMethod/README.md)

## Elementos

| Elemento de diseño | Tipo | Código |
| --- | --- | --- |
| `access_control\page::export_for_template` | método | `classes/output/access_control/page.php:80` |
| `toggleGate` | módulo AMD | `amd/src/gate_toggle.js:36` |
| `toggle.php` | página | `pages/access_control/toggle.php:45` |

## Secuencia

![Secuencia](./sequence.svg)

## Contratos

| Operación | Entrada | Salida | Errores |
| --- | --- | --- | --- |
| `pages/access_control/toggle.php` | `gate`, `value`, `sesskey` | `{"enabled": true}` | falta la capacidad; clave de sesión no válida; método desconocido |

## Datos que toca

| Tabla o entidad | Operación |
| --- | --- |
| `config_plugins` | actualización (`enablesessiongate`, `enableipgate`, `enabletokengate`, `enablewstokengate`) |
