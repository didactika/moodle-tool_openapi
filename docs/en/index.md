---
title: OpenAPI documentation
summary: "Publish your site's web service catalog as an OpenAPI document."
order: 1
---

`tool_openapi` publishes the web service functions installed on a Moodle site as an OpenAPI 3.1 document, with a bundled
Swagger UI viewer and four independent ways to control who may read it. It describes what the site actually has
installed, so a plugin that adds functions adds operations.

**Closed by default.** On a fresh install every access method is off and the endpoint answers `403` to everyone.

![The Access control page with the endpoint address and the four access methods, all off](asset:en/access-control.png)

## Where to start

- [Install the plugin](page:getting-started/installation) and follow the [quick start](page:getting-started/quick-start).
- Decide who may read the document in [access control](page:concepts/access-control).
- Understand [the generated document](page:concepts/openapi-document).
- Browse the catalog in [the viewer](page:guides/viewer), or [automate](page:guides/automation) it.
- Look up [the endpoint](page:reference/endpoint), [settings](page:reference/settings), [permissions](page:reference/permissions),
  [compatibility](page:reference/compatibility) and [privacy](page:reference/privacy).
- See how the plugin is built in the [technical documentation](page:technical/index).
