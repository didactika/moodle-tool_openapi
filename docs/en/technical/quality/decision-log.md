---
id: LOG
status: draft
origin: code
sourceOfTruth: code
---

# Decisions and discarded ideas

## Decisions

| ID | Date | Decision | Why |
| --- | --- | --- | --- |
| DEC-001 | 2026-08-11 | The four access methods are independent and it is enough that one accepts. | A person, a server and an integration identify themselves in different ways, and a site turns on only what it needs. |
| DEC-002 | 2026-08-12 | The document is built and kept whole, and narrowed in each reading. | One cache serves every reader, and nothing kept depends on who asks. |
| DEC-003 | 2026-08-12 | A token is deleted, not marked as revoked. | What must last is the record of who deleted it, and that is in the log. |
| DEC-004 | 2026-08-12 | Swagger UI comes with the plugin. | The viewer works on a site without a way out to the Internet. |
| DEC-005 | 2026-10-12 | The errors of a function are described in the answer `200`. | It is how the REST protocol of Moodle gives them. |
| DEC-006 | 2026-10-13 | The RESTful protocol is a conversion of the document of the REST protocol. | The functions are read once and both documents say the same about them. |
| DEC-007 | 2026-10-13 | The web service token is a security scheme, not a parameter of each operation. | The viewer asks for it once, and a generated client takes it as its credential. |
| DEC-008 | 2026-12-28 | The routes of the Moodle API are taken from the description that Moodle makes of them. | Moodle already describes them in OpenAPI; the plugin joins both without writing them again. |
| DEC-009 | 2026-12-28 | The administration pages open with `tool/openapi:manage`, without `moodle/site:config`. | Managers have that capability from the start and could not reach the pages. |

## Discarded

| Idea | Why it was discarded |
| --- | --- |
| Accepting the token of the plugin in the address. | Addresses stay in the logs of the servers and in the history of browsers. |
| Asking for `wsfunction` as a parameter of each operation. | Its value is always the name of the path, so it asked for something already known. |
| Leaving out a function that cannot be described without saying so. | The document looked complete and was not; now it lists them. |
