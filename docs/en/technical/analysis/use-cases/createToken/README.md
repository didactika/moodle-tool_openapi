---
id: UC-004
name: createToken
title: Create a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-004 Create a token — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/createToken/README.md) | **Analysis** | [Design](../../../design/use-cases/createToken/README.md) | [Implementation](../../../implementation/use-cases/createToken/README.md) | [Tests](../../../implementation/use-cases/createToken/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/createToken/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| CreateTokenView | boundary | The form, and the notice with the text of the token. |
| TokenController | control | Creates, lists and deletes tokens, and gives their text once. |
| Token | entity | A credential of the plugin that only reads the document. |
| WebServiceFunction | entity | A function that Moodle or a plugin offers to external systems. Moodle keeps it. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `TokenController` checks the data with `validateToken` before creating anything. |
| A2 | The view closes without calling `TokenController`. |
| A3 | `TokenController` no longer has the text: `takeText` answers without it. |

## Collaboration

![Collaboration](./collaboration.svg)

## Notes

The text passes from the form to the list through the session of the administrator. It never reaches the database.
