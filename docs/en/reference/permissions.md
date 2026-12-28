---
title: Permissions
summary: "The capabilities of the plugin and who has them by default."
order: 40
---

All three are checked in the system context. By default only the manager role has them; site administrators pass every
capability check.

| Capability | Name on screen | Default roles | Allows |
|---|---|---|---|
| `tool/openapi:manage` | Manage OpenAPI documentation settings, tokens and IP rules | Manager | The pages of the plugin: the access methods, the tokens, the IP rules, the viewer, the downloads and the cache purge. It has a configuration risk |
| `tool/openapi:view` | View the OpenAPI documentation | Manager | With the *Moodle session* method, reading the document of one service (`?service=`) |
| `tool/openapi:viewfullcatalog` | View the full webservice catalog with a Moodle session | Manager | With the *Moodle session* method, reading the whole catalog |

The two `view` capabilities count only while the *Moodle session* method is on, see
[access control](page:concepts/access-control#moodle-session). The viewer and the downloads need `tool/openapi:manage`
alone.
