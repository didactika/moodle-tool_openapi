---
id: UC-002
name: changeAccessMethod
title: Activar o desactivar un método de acceso
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Activar o desactivar un método de acceso — implementación

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeAccessMethod/README.md) | [Análisis](../../../analysis/use-cases/changeAccessMethod/README.md) | [Diseño](../../../design/use-cases/changeAccessMethod/README.md) | **Implementación** | [Pruebas](../../../implementation/use-cases/changeAccessMethod/README.md#pruebas) |

Diseño: [README](../../../design/use-cases/changeAccessMethod/README.md)

## Código

| Elemento | Tipo | Ubicación | Verificado |
| --- | --- | --- | --- |
| `access_control\page::export_for_template` | método | `classes/output/access_control/page.php:80` | sí |
| `toggleGate` | módulo AMD | `amd/src/gate_toggle.js:36` | sí |
| `toggle.php` | página | `pages/access_control/toggle.php:45` | sí |

## Pruebas

| Prueba | Cubre | Ubicación | Resultado |
| --- | --- | --- | --- |
| La página enumera los cuatro métodos | paso 1 | `tests/output/access_control_page_test.php:33` | pasa |
| El conmutador muestra lo guardado | paso 1 | `tests/output/access_control_page_test.php:102` | pasa |
| El conmutador lleva lo que necesita para guardar | paso 1 | `tests/output/access_control_page_test.php:86` | pasa |
| Un gestor abre las páginas | RN-017 | `tests/settings_test.php:49` | pasa |
| Sin prueba automática | paso 2, A1 |  | sin ejecutar |
