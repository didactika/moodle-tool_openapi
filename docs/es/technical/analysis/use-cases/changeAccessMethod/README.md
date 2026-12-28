---
id: UC-002
name: changeAccessMethod
title: Activar o desactivar un método de acceso
status: draft
origin: code
sourceOfTruth: code
---

# UC-002 Activar o desactivar un método de acceso — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/changeAccessMethod/README.md) | **Análisis** | [Diseño](../../../design/use-cases/changeAccessMethod/README.md) | [Implementación](../../../implementation/use-cases/changeAccessMethod/README.md) | [Pruebas](../../../implementation/use-cases/changeAccessMethod/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/changeAccessMethod/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| ChangeAccessMethodView | frontera | La página de los métodos, con un conmutador para cada uno. |
| AccessMethodController | control | Prueba los métodos activados, y los activa y desactiva. |
| Método de acceso (AccessMethod) | entidad | Una manera de aceptar a un lector: sesión, dirección, token del plugin o token de servicio web. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `ChangeAccessMethodView` deshace el movimiento del conmutador. |

## Colaboración

![Colaboración](./collaboration.svg)
