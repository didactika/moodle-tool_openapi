---
id: UC-001
name: readDocument
title: Leer el documento
status: draft
origin: code
sourceOfTruth: code
---

# UC-001 Leer el documento — realización del análisis

| Resumen | Requisitos | Análisis | Diseño | Implementación | Pruebas |
| --- | --- | --- | --- | --- | --- |
| [Casos de uso](../../../requirements/use-case-overview.svg) | [Requisitos](../../../requirements/use-cases/readDocument/README.md) | **Análisis** | [Diseño](../../../design/use-cases/readDocument/README.md) | [Implementación](../../../implementation/use-cases/readDocument/README.md) | [Pruebas](../../../implementation/use-cases/readDocument/README.md#pruebas) |

Requisitos: [README](../../../requirements/use-cases/readDocument/README.md)

## Clases participantes

| Clase | Estereotipo | Responsabilidad |
| --- | --- | --- |
| DocumentApi | frontera | La dirección que responde con el documento. |
| AccessMethodController | control | Prueba los métodos activados, y los activa y desactiva. |
| DocumentController | control | Construye, conserva, reduce y convierte el documento. |
| Método de acceso (AccessMethod) | entidad | Una manera de aceptar a un lector: sesión, dirección, token del plugin o token de servicio web. |
| Alcance (Scope) | entidad | Lo que puede ver un lector: todo, o algunas funciones. |
| Servicio externo (ExternalService) | entidad | Una lista de funciones con nombre, que guarda Moodle. |
| Documento (Document) | entidad | La descripción OpenAPI de lo que se puede pedir al sitio: las funciones, las rutas de la API de Moodle, o ambas. |

## Flujos alternativos

| ID | Clases y mensajes que lo atienden |
| --- | --- |
| A1 | `DocumentApi` rechaza la petición antes de que intervenga ningún control. |
| A2 | `AccessMethodController` responde a `authorize` sin alcance. |
| A3 | `DocumentController` pregunta a `Scope` con `isUnrestricted` y rechaza. |
| A4 | `DocumentController` no encuentra el servicio en `ExternalService`. |
| A5 | `DocumentController` construye el `Document` con sus operaciones antes de reducirlo. |
| A6 | `DocumentController` marca en el `Document` la API que falta. |

## Colaboración

![Colaboración](./collaboration.svg)

## Notas

`Token` e `IpRule` los leen sus métodos y se dibujan en el diagrama del paquete Acceso.
