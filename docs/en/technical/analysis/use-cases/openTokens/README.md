---
id: UC-003
name: openTokens
title: See the tokens
status: draft
origin: code
sourceOfTruth: code
---

# UC-003 See the tokens — analysis realization

| Overview | Requirements | Analysis | Design | Implementation | Tests |
| --- | --- | --- | --- | --- | --- |
| [Use cases](../../../requirements/use-case-overview.svg) | [Requirements](../../../requirements/use-cases/openTokens/README.md) | **Analysis** | [Design](../../../design/use-cases/openTokens/README.md) | [Implementation](../../../implementation/use-cases/openTokens/README.md) | [Tests](../../../implementation/use-cases/openTokens/README.md#tests) |

Requirements: [README](../../../requirements/use-cases/openTokens/README.md)

## Participating classes

| Class | Stereotype | Responsibility |
| --- | --- | --- |
| OpenTokensView | boundary | The page with the list of tokens. |
| TokenController | control | Creates, lists and deletes tokens, and gives their text once. |
| Token | entity | A credential of the plugin that only reads the document. |

## Alternative flows

| ID | Classes and messages that handle it |
| --- | --- |
| A1 | `TokenController` answers with an empty list and the view shows its message. |

## Collaboration

![Collaboration](./collaboration.svg)
