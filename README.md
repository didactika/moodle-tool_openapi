<div align="center">

<img src="pix/icon.svg" width="96" alt="Plugin OpenAPI documentation Icon">

# OpenAPI documentation for Moodle

*Publish your site's own web service catalog as an OpenAPI document, to whom you choose*

[![Release](https://img.shields.io/github/v/release/didactika/moodle-tool_openapi?style=flat-square&filter=v*-m405)](https://github.com/didactika/moodle-tool_openapi/releases)
[![Moodle](https://img.shields.io/badge/Moodle-4.5_to_5.2-f98012?style=flat-square&logo=moodle&logoColor=white)](https://moodle.org)
[![PHP](https://img.shields.io/badge/PHP-8.1+-777bb4?style=flat-square&logo=php&logoColor=white)](https://www.php.net)
[![License](https://img.shields.io/badge/License-GPL_v3-blue?style=flat-square)](LICENSE)

[Documentation](https://docs.didactika.org/en/plugins/tool-openapi/) • [Overview](#overview) • [Installation](#installation) • [Usage](#usage) • [Configuration](#configuration) • [Troubleshooting](#troubleshooting)

</div>

OpenAPI documentation (`tool_openapi`) is a Moodle admin tool that publishes the web service functions installed on a site as an **OpenAPI 3.1 document**, with a bundled Swagger UI viewer and four independent ways to control who may read it.

> [!IMPORTANT]
> **Closed by default.** On a fresh install every access method is off and the document endpoint answers `403` to everyone, including administrators. Turn a method on under **Access control**.

## Overview

The catalog is built by reading the functions the site has registered, so a plugin that adds functions adds operations, and one that is removed takes them away. Nothing is written by hand.

- **Formats:** OpenAPI 3.1 or 3.0, as JSON or YAML.
- **Protocols:** Moodle's REST server, or Catalyst's `webservice_restful` protocol.
- **APIs:** the web service functions, the routes of Moodle's router, or both in one document.
- **Access:** a Moodle session, an IP allowlist, a token issued by the plugin, or an existing web service token, each limited to what you choose.
- **Viewer:** browse the catalog and send real requests with **Try it out**.
- **Command line:** write the document without a request or a token, and compare two of them.

The plugin documents the API. It reads the web service configuration of the site and never changes it, and no access method grants more than it states.

## Installation

**Requirements:** Moodle 4.5 to 5.2, with the PHP version it requires. For Moodle 5.3, use the `main` branch and the `-m503` releases.

| Moodle | Branch | Releases |
|---|---|---|
| 4.5 to 5.2 | `MOODLE_405_STABLE` | `X.Y.Z-m405` |
| 5.3 | `main` | `X.Y.Z-m503` |

**From a release:** download the latest release ZIP, go to **Site administration > Plugins > Install plugins**, upload the file and follow the prompts.

**From Git:**

```bash
cd /path/to/moodle
# Moodle 4.5 and 5.0; on 5.1 and 5.2 the target is public/admin/tool/openapi.
git clone -b MOODLE_405_STABLE https://github.com/didactika/moodle-tool_openapi.git admin/tool/openapi
php admin/cli/upgrade.php
```

## Usage

1. Go to **Site administration > Plugins > Admin tools > OpenAPI documentation**.
2. On **Access control**, turn on **Plugin token** and use its cog to create a token. It is shown only once.
3. Request the document:

```console
curl -fsS -H "Authorization: Bearer $TOKEN" \
  'https://moodle.example/admin/tool/openapi/openapi.php?format=yaml' -o openapi.yaml
```

| Parameter | Values | Default |
|---|---|---|
| `format` | `json`, `yaml` | `json` |
| `version` | `3.1`, `3.0` | `3.1` |
| `service` | An external service shortname | All functions in the caller's scope |
| `protocol` | `rest`, `restful` | `rest` |
| `api` | `classic`, `core`, `all` | `classic` |

`api=core` documents the routes of Moodle's router, and `api=all` puts them next to the web service functions. Those routes belong to no external service, so only a caller with the whole catalog gets them.

Whoever can run PHP on the server can write the same document from the command line (on 5.1 and 5.2 the path starts with `public/`):

```console
php admin/tool/openapi/cli/generate.php --service=my_service --output=openapi.json
```

To see what an upgrade would break for a client, compare two saved documents. The exit code is `1` on a breaking change and `2` on bad input:

```console
php admin/tool/openapi/cli/compare.php --from=before.json --to=after.json
```

## Configuration

Every method is off after installation. A request is authorised when any enabled method accepts it.

| Method | Credential | What the caller reads |
|---|---|---|
| Moodle session | The browser session of a logged-in user | The whole catalog with `tool/openapi:viewfullcatalog`, or one service at a time with `tool/openapi:view` |
| IP address | None | The functions of the matching rule, or all of them |
| Plugin token | `Authorization: Bearer <token>` | The functions of the token, or all of them |
| Existing web service token | `?wstoken=<token>` | The functions of that token's service |

An existing web service token is accepted only while Moodle would let it call a function: web services and the REST or RESTful protocol are enabled, the user of the token holds the capability of that protocol and may log in, the token is permanent, and the token and its service admit the user and the address. In maintenance mode, the user also needs maintenance access.

### Capabilities

All capabilities apply in the system context.

| Capability | Default roles | Allows the user to |
|---|---|---|
| `tool/openapi:view` | Manager | Read one service at a time through the Moodle session method |
| `tool/openapi:viewfullcatalog` | Manager | Read the whole catalog through the Moodle session method |
| `tool/openapi:manage` | Manager | Manage access and download the document. The pages appear in the administration tree for whoever holds it |

An hourly scheduled task rebuilds the cached document.

### Privacy

The plugin stores which user issued each token. That is exported with the user's data, without the token itself; a deletion request removes the user from the token and keeps the token working.

## Troubleshooting

| Problem | Possible cause |
|---|---|
| `403 {"error":"access_denied"}` | No access method is enabled for that credential, the token or the IP rule does not allow the request, or `Authorization` does not reach PHP (Apache with PHP-FPM or CGI needs `CGIPassAuth On`) |
| **Try it out** answers `403` with an empty body | Web services or the REST protocol are disabled on the site |
| **Try it out** answers `200` with an `exception` | That is how Moodle reports web service errors; read `errorcode`. A token of this plugin does not work to call functions |
| `403 {"error":"api_not_allowed"}` | `api=core` or `api=all` with a credential limited to a service or a list of functions |
| A function is missing | Its plugin is not installed, the caller's scope excludes it, or it is listed under `x-moodle-skipped-functions` |

## Bundled libraries

The viewer uses [Swagger UI](https://github.com/swagger-api/swagger-ui) (Apache 2.0), shipped under `thirdparty/swagger-ui` and declared in `thirdpartylibs.xml`. Nothing is loaded from a CDN.

## Getting help

To report a bug or request a feature, please open an [issue](https://github.com/didactika/moodle-tool_openapi/issues). Include your Moodle and PHP versions, the plugin settings involved and the steps that reproduce the problem. Do not include passwords, tokens or personal data.

Report security problems privately through the repository's [security advisory form](https://github.com/didactika/moodle-tool_openapi/security/advisories/new).
