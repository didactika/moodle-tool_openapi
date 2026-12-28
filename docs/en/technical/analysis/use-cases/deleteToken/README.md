---
id: UC-005
name: deleteToken
title: Delete a token
status: draft
origin: code
sourceOfTruth: code
---

# UC-005 Delete a token — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/deleteToken/README.md) | **Analysis** | [Design](../../../design/use-cases/deleteToken/README.md) | [Implementation](../../../implementation/use-cases/deleteToken/README.md) | [Tests](../../../implementation/use-cases/deleteToken/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/deleteToken/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| DeleteTokenView | boundary | The question before deleting. |
| MoodleLog | boundary | The log of the site, which keeps the event. |
| TokenController | control | Creates, lists and deletes tokens, and gives their text once. |
| Token | entity | A credential of the plugin that only reads the document. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | The view closes without calling `TokenController`. |
| A2 | `TokenController` does not find the `Token`. |

## Collaboration

![Collaboration](./collaboration.svg)
