---
id: CFG
status: draft
origin: code
sourceOfTruth: code
---

# Project configuration

| Item | Value |
| --- | --- |
| Language | PHP 8.1 or later, JavaScript |
| Framework | Moodle 4.5 to 5.2 (`version.php:32`) |
| Persistence | Moodle database, tables in `db/install.xml`; caches in `db/caches.php` |
| Testing | PHPUnit |
| Build and run | Scripts: the JavaScript build of Moodle. Explained in [Development](page:guides/developers/development) |
| Continuous integration | `.github/workflows/ci.yml` |

## Settings of the site

| Setting | Default | What it does | Location |
| --- | --- | --- | --- |
| `enablesessiongate` | Off | Accepts a session of Moodle with the right capability. | `classes/access/session_gate.php:49` |
| `enableipgate` | Off | Accepts the addresses of the IP rules. | `classes/access/ip_gate.php:43` |
| `enabletokengate` | Off | Accepts the tokens of the plugin. | `classes/access/token_gate.php:38` |
| `enablewstokengate` | Off | Accepts the web service tokens of Moodle. | `classes/access/wstoken_gate.php:45` |

They are changed in **Access control** and explained in [Access control](page:concepts/access-control).

## Environment variables

None: the plugin reads only the configuration of Moodle.
