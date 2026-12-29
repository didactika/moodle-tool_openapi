---
title: Compatibility
summary: "The Moodle versions of each line and how to move from one version to another."
order: 50
---

## Versions

| Plugin | Moodle | Branch | Releases |
|---|---|---|---|
| 2.0.0 | 4.5 to 5.2 | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 2.0.0 | 5.3 | `main` | `X.Y.Z-m503` |

Each release needs the PHP version that its Moodle needs.

## From 1.0.0

Update the plugin as [installation](page:getting-started/installation#upgrading) says. Then:

- **Generate again every client built from the document of 1.0.0.** The token is a security scheme instead of a
  parameter of each operation, `wsfunction` is no longer a parameter, errors are described inside the `200` response,
  and several types and required fields changed. The requests that Moodle receives are the same.
- The pages of the plugin open for whoever has `tool/openapi:manage`, which managers have by default. Remove the
  capability from the role to keep them out.

## From Moodle 5.2 to 5.3

Replace the plugin with a release of the 5.3 line when you upgrade the site.
