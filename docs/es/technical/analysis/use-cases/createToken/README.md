---
id: UC-004
name: createToken
title: Crear un token
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Crear un token — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/createToken/README.md) | **Análisis** | [Diseño](../../../design/use-cases/createToken/README.md) | [Implementación](../../../implementation/use-cases/createToken/README.md) | [Pruebas](../../../implementation/use-cases/createToken/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/createToken/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| CreateTokenView | frontera | El formulario, y el aviso con el texto del token. |
| TokenController | control | Crea, enumera y elimina tokens, y da su texto una vez. |
| Token | entidad | Una credencial del plugin que solo lee el documento. |
| Función de servicio web (WebServiceFunction) | entidad | Una función que Moodle o un plugin ofrece a sistemas externos. La guarda Moodle. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `TokenController` comprueba los datos con `validateToken` antes de crear nada. |
| A2 | La vista se cierra sin llamar a `TokenController`. |
| A3 | `TokenController` ya no tiene el texto: `takeText` responde sin él. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

El texto pasa del formulario a la lista por la sesión del administrador. Nunca llega a la base de datos.
