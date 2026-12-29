---
id: UC-005
name: deleteToken
title: Eliminar un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Eliminar un token — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/deleteToken/README.md) | **Análisis** | [Diseño](../../../design/use-cases/deleteToken/README.md) | [Implementación](../../../implementation/use-cases/deleteToken/README.md) | [Pruebas](../../../implementation/use-cases/deleteToken/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/deleteToken/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DeleteTokenView | frontera | La pregunta antes de eliminar. |
| MoodleLog | frontera | El registro del sitio, que guarda el evento. |
| TokenController | control | Crea, enumera y elimina tokens, y da su texto una vez. |
| Token | entidad | Una credencial del plugin que solo lee el documento. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | La vista se cierra sin llamar a `TokenController`. |
| A2 | `TokenController` no encuentra el `Token`. |

## Colaboración

![Colaboración](./collaboration.svg)
