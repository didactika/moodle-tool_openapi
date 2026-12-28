---
title: Settings
summary: "The settings of the plugin and its scheduled task."
order: 30
---

## Settings

The plugin has no settings form. Its four settings are the switches of **Site administration → Plugins → Admin tools →
OpenAPI documentation → Access control**, and each change is saved at once. Changing them needs `tool/openapi:manage`.

| Switch | Setting of `tool_openapi` | Default | On, it accepts |
|---|---|---|---|
| Moodle session | `enablesessiongate` | Off | The session of a user with the capability |
| IP address | `enableipgate` | Off | A request from the address of an enabled [IP rule](page:guides/ip-rules) |
| Plugin token | `enabletokengate` | Off | A [token](page:guides/tokens) of the plugin |
| Existing webservice token | `enablewstokengate` | Off | A web service token of Moodle |

Each change is listed in **Site administration → Reports → Config changes**.

[Access control](page:concepts/access-control) explains each method and what it lets the caller read.

## Scheduled task

| Task | Class | Default schedule | What it does |
|---|---|---|---|
| Regenerate the cached OpenAPI catalog document | `tool_openapi\task\regenerate_spec_task` | Every hour, at minute 5 | Empties the cache of the document and builds it again |

Change its schedule in **Site administration → Server → Tasks → Scheduled tasks**. Without it the document is still
correct: a request that finds the cache empty builds it.
