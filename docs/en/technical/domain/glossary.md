---
id: GLO
status: draft
origin: code
sourceOfTruth: code
---

# Glossary

One term for each meaning, in the interface, in the model and in these pages.

| Term | Meaning | Avoid |
| --- | --- | --- |
| Document | The OpenAPI description of what the site can be asked to do: the functions, the routes of the Moodle API, or both. | spec |
| Catalog | All the functions of the site, before narrowing them for a reader. | inventory |
| Operation | One request that the document describes: a function or a route of Moodle. | service call |
| Access method | A way of accepting a reader: session, address, token of the plugin or web service token. | gate |
| Scope | What a reader may see: everything, or some functions. | visibility |
| Plugin token | A credential of the plugin that only reads the document. | API key |
| Web service token | A credential of Moodle that calls functions. The plugin does not create it. | external token |
| IP rule | An address, or a range, that reads the document without a credential. | allowlist |
| Web service function | A function that Moodle or a plugin offers to external systems. Moodle keeps it. | remote function |
| External service | A named list of functions, kept by Moodle. | service list |
| Moodle API | The routes of the router of Moodle, which are not web service functions. | new API |
| Classic | The API of the web service functions. | old API |
| Protocol | How a function is called: REST, of Moodle, or RESTful, of the plugin `webservice_restful`. | transport |
| Breaking change | A change after which a client built against the earlier document may fail. | incompatibility |

In the code, an access method is an `access_gate` and the text of a plugin token is never stored, only its `tokenhash`.
