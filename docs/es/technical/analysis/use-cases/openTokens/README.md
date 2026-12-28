---
id: UC-003
name: openTokens
title: Ver los tokens
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 Ver los tokens — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/openTokens/README.md) | **Análisis** | [Diseño](../../../design/use-cases/openTokens/README.md) | [Implementación](../../../implementation/use-cases/openTokens/README.md) | [Pruebas](../../../implementation/use-cases/openTokens/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/openTokens/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| OpenTokensView | frontera | La página con la lista de tokens. |
| TokenController | control | Crea, enumera y elimina tokens, y da su texto una vez. |
| Token | entidad | Una credencial del plugin que solo lee el documento. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `TokenController` responde con una lista vacía y la vista muestra su mensaje. |

## Colaboración

![Colaboración](./collaboration.svg)
