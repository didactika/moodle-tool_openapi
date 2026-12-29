# Documentation captures

One recipe per capture. Each runs in English and in Spanish and writes to `docs/_assets/<language>/`. What the recipes share (site and account) is in `_defaults.json`.

## Site

A local Moodle 4.5 to 5.2 with the plugin, the English and Spanish language packs and the theme Boost. Web services can stay off. Recipes point at `http://localhost:8405`; another one can be given when they run.

## Environment

`DOCS_PASSWORD`: password of the example account. `seed.php` sets it.

## Example data

All names are invented. From the Moodle root, as the web server user:

```bash
DOCS_PASSWORD='<password>' php admin/tool/openapi/tests/docs/seed.php
```

From Moodle 5.1 the path starts with `public/`. The script can run again, and `--remove` deletes what it made.

| Account | Name | Role |
| --- | --- | --- |
| `oamanager` | Marta Olivares | Manager |

It also makes two IP rules and two tokens whose names start with `oa.`. The secret of each token is random and discarded, so no token can be used.

## Capture

Run the recipes from the root of the repository with `DOCS_PASSWORD` set. No recipe saves a form, so the data does not have to be reset between runs.
