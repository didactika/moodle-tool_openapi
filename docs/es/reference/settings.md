---
title: Ajustes
summary: "Los ajustes del plugin y su tarea programada."
order: 30
---

## Ajustes

El plugin no tiene formulario de ajustes. Sus cuatro ajustes son los interruptores de **Administración del sitio →
Extensiones → Herramientas de administración → Documentación OpenAPI → Control de acceso**, y cada cambio se guarda al
momento. Para cambiarlos hace falta `tool/openapi:manage`.

| Interruptor | Ajuste de `tool_openapi` | Por defecto | Activado, acepta |
|---|---|---|---|
| Sesión de Moodle | `enablesessiongate` | Desactivado | La sesión de un usuario con la capacidad |
| Dirección IP | `enableipgate` | Desactivado | Una petición desde la dirección de una [regla de IP](page:guides/ip-rules) activada |
| Token del plugin | `enabletokengate` | Desactivado | Un [token](page:guides/tokens) del plugin |
| Token de servicio web existente | `enablewstokengate` | Desactivado | Un token de servicio web de Moodle |

Cada cambio aparece en **Administración del sitio → Informes → Cambios de configuración**.

[Control de acceso](page:concepts/access-control) explica cada método y qué permite leer a quien llama.

## Tarea programada

| Tarea | Clase | Horario por defecto | Qué hace |
|---|---|---|---|
| Regenerar el documento del catálogo OpenAPI en caché | `tool_openapi\task\regenerate_spec_task` | Cada hora, en el minuto 5 | Vacía la caché del documento y lo vuelve a construir |

Cambie su horario en **Administración del sitio → Servidor → Tareas → Tareas programadas**. Sin ella el documento sigue
siendo correcto: una petición que encuentra la caché vacía lo construye.
