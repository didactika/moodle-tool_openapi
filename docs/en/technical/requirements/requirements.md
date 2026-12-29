---
id: RQ
status: draft
origin: code
sourceOfTruth: code
---

# Requirements catalogue

The requirements were read in the code. Their priority is a proposal until someone confirms it (Q-004).

## Functional

| ID | Requirement | Priority | Origin | Confirmed by | Use cases |
| --- | --- | --- | --- | --- | --- |
| RF-001 | The site describes in an OpenAPI document every web service function it has. | Must | `classes/generator/document_builder.php:81` | Q-004 | UC-001 |
| RF-002 | The document is read only through the methods that the administrator turns on. | Must | `classes/access/access_checker.php:64`, `pages/access_control/toggle.php:45` | Q-004 | UC-001, UC-002 |
| RF-003 | The administrator creates, reviews and deletes tokens that only read the document. | Must | `pages/tokens/create.php:52`, `pages/tokens/delete.php:52` | Q-004 | UC-003, UC-004, UC-005 |
| RF-004 | The administrator lets certain addresses read the document without a credential. | Must | `pages/ip_rules/create.php:48`, `classes/access/ip_gate.php:52` | Q-004 | UC-006, UC-007, UC-008, UC-009 |
| RF-005 | A reader receives only the functions of the service asked for and of their scope. | Must | `classes/access/scope.php:119`, `classes/generator/service_filter.php:43` | Q-004 | UC-001 |
| RF-006 | The document is given for the REST or the RESTful protocol, in version 3.1 or 3.0, and in JSON or YAML. | Should | `classes/generator/restful_converter.php:52`, `classes/generator/openapi_downgrader.php:52`, `classes/generator/yaml_encoder.php:60` | Q-004 | UC-001, UC-010, UC-012, UC-014 |
| RF-007 | The document can also describe the routes of the Moodle API, alone or with the functions. | Should | `classes/generator/api_composer.php:64` | Q-004 | UC-001, UC-010, UC-011, UC-012, UC-014 |
| RF-008 | The administrator browses the document and tries its operations inside the site. | Should | `pages/documentation/viewer.php:49`, `amd/src/viewer.js:164` | Q-004 | UC-010, UC-011 |
| RF-009 | The administrator downloads the whole document. | Should | `pages/documentation/download.php:61` | Q-004 | UC-012 |
| RF-010 | The document is ready before it is asked for, and can be renewed on demand. | Should | `classes/task/regenerate_spec_task.php:47`, `classes/local/document_cache.php:79` | Q-004 | UC-013, UC-016 |
| RF-011 | The document is written from the command line, without a request or a credential. | Should | `classes/local/cli_generator.php:57` | Q-004 | UC-014 |
| RF-012 | Two documents are compared to know which changes break a client. | Could | `classes/local/document_comparator.php:94` | Q-004 | UC-015 |
| RF-013 | Creating and deleting a token is recorded in the log of the site. | Should | `classes/event/token_created.php:32`, `classes/event/token_deleted.php:35` | Q-004 | UC-004, UC-005 |

## Non-functional

| ID | Quality attribute | Requirement | Measure | Priority |
| --- | --- | --- | --- | --- |
| RNF-001 | Compatibility | The plugin works on Moodle 4.5 to 5.2, on PostgreSQL and MariaDB. | 10 automated test jobs pass on Moodle 4.5 and 5.2, with PHP 8.1 to 8.4. | Must |
| RNF-002 | Security | Nobody reads the document of a new installation, and a stolen copy of the database does not hold the text of any token. | 0 of 4 methods on after installing (RN-001); 1 hash and 0 texts for each token (RN-009). | Must |
| RNF-003 | Performance | A reading does not build the document while it is kept. | 1 rebuilding each hour (`db/tasks.php:32`). A time limit is open: Q-002. | Should |
| RNF-004 | Privacy | The plugin declares and exports who created each token, and forgets it when their data are deleted. | 1 table declared; 7 tests of the provider pass. | Must |
| RNF-005 | Independence | The viewer loads nothing from outside the site. | 0 files from other servers; Swagger UI comes in the plugin (`thirdpartylibs.xml`). | Should |
| RNF-006 | Localisation | Every text of the interface is translated to English, Spanish, Portuguese, Italian and French. The texts of Swagger UI stay in English. | 5 languages with 96 texts each. | Should |

## Business rules

The rules are in the [domain model](../domain/README.md); each use case repeats the ones it applies.
