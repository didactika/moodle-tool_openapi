# Changelog

All notable changes to this plugin are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [2.0.0-m503] - 2026-12-28

**Regenerate every client built against 1.0.0.** The token is now a security
scheme instead of a parameter, `wsfunction` is no longer a parameter, errors
are documented inside the `200` response, and several types and required flags
changed. The requests Moodle receives are the same.

### Added

- One document for both APIs: `?api=core|all` on `openapi.php` and the
  download page, `--api` on `cli/generate.php`, adds the routes of Moodle's
  router, taken from core's own description of them, each with its own server
  and security. `classic` stays the default. Only callers with the whole
  catalog get them: a narrowed scope is answered `403 api_not_allowed`, and
  `?service=` with them `400 service_not_allowed_with_api`. If core cannot
  describe its routes, the gap is listed under `x-moodle-skipped-apis`. Schema
  types core writes as PHP class names become `object`, and 3.0 gets one
  `example` where core lists several.
- `x-moodle-replaced-by`, in `?api=all`, on the user preference functions that
  core's own JavaScript replaced with a route.
- A Classic / Moodle API / Both switch in the viewer. Try it out calls core's
  routes with the session and its key.
- `cli/compare.php` compares two documents and reports what would break a
  client, as text, JSON or Markdown, with an exit code for pipelines.
- Support for Moodle 5.3.
- The viewer follows the dark color mode of the site.
- `cli/generate.php` writes the document from the command line, without a
  request or a token: `--service`, `--protocol` and `--output`, built fresh
  with server URLs relative to the site. An unknown service or protocol
  exits non-zero.
- `?protocol=restful` documents Catalyst's `webservice_restful` protocol:
  per-function URLs, the token in the `Authorization` header, JSON bodies
  and errors under `400`/`401`. A client generated from it (checked with
  hey-api) calls Moodle without any request rewriting. The viewer gets a
  REST / RESTful switch when the plugin is installed, and its download page
  takes the same `protocol` parameter.
- The viewer's Try it out sends the body in Moodle's bracket syntax, rebuilt
  from the values typed in: arrays as `name[0]`, JSON objects flattened to
  `name[key]`, booleans as `1`/`0`, empty values left out. Swagger UI's own
  encoding (comma-joined arrays, JSON strings, `true`) is rejected by Moodle.
- `x-moodle-skipped-functions` at the document root lists the functions that
  could not be introspected, instead of dropping them silently.
- Core's warning and file items are shared as `components/schemas/Warning`
  and `File` where a function uses them unchanged.
- The comparison reports as breaking the new values an answer may give, an
  answer that stops being limited to a list of values, and a request body that
  becomes required.

### Changed

- Turning an access method on or off is written to the configuration changes
  report of the site.
- The administration pages open for whoever holds `tool/openapi:manage`, which
  managers have by default. They used to need `moodle/site:config` too.
- `wstoken` is a security scheme (`apiKey` in the query) instead of a
  parameter of every operation: the viewer asks for it once under
  Authorize, and a generated client takes it as auth. The request on the
  wire is unchanged. Clients generated before this pass it per call and need
  regenerating.
- `wsfunction` is no longer a parameter: the path's last segment already
  names the function, and the viewer adds it when it retargets Try it out to
  `server.php`. A client maps the path the same way.
- This line of the plugin supports Moodle 5.3 only; Moodle 4.5 to 5.2 have
  their own line and releases.
- The documentation is published on docs.didactika.org, in English and Spanish.
- The release ZIP carries only the English strings and leaves out the
  documentation; other languages come from Moodle's language packs.

### Security

- The existing webservice token method now accepts a token only when Moodle
  would let it call a function over a protocol this plugin documents. It
  used to check only the token's expiry and the service being enabled. It
  now also refuses:
  - with web services disabled, or neither `rest` nor `restful` enabled;
  - a user without `webservice/rest:use` (or `webservice/restful:use`) in
    the token's context;
  - a token that is not permanent, used from an address its IP restriction
    excludes, or bound to a session that is gone;
  - a user who is deleted, not confirmed, suspended, on `nologin` or on a
    disabled authentication plugin, or whose password has expired;
  - a service whose required capability or allowed users (with their own
    expiry and IP restriction) exclude the user;
  - in maintenance mode, a user without maintenance access.

### Fixed

- The Spanish interface addresses the person as *usted* everywhere; some texts used *tú*.
- Webservice errors are now documented inside the `200` response (`anyOf`
  the result or `WebserviceError`), since Moodle's REST server answers every
  error with HTTP 200. The `default` response, which no real request ever
  hit, is gone; `403` documents web services or REST being disabled.
- `WebserviceError` matches what Moodle emits: `errorcode` is optional and
  `debuginfo` (debugging on only) is declared.
- A function without a return value documents the JSON literal `null` on
  success instead of an empty body (3.0: `nullable` + `enum: [null]`).
- `moodlewsrestformat` is required and `json`-only. It used to advertise a
  `json` default although Moodle falls back to XML when it is omitted.
- Request bodies spell out Moodle's PHP bracket encoding
  (`courseids[0]=2`, `users[0][username]=…`), booleans as `0`/`1`, and
  unknown keys being rejected, with an `x-moodle-encoding: php-brackets`
  extension.
- `PARAM_RAW` in a response is `string | number | boolean`: Moodle hands
  the value back uncleaned, so a PHP int or bool reaches the client as is.
  Request bodies, form-encoded, keep `string`. 3.0 spells it as an `anyOf`.
- `PARAM_PERMISSION` is an `integer`.
- `PARAM_URL` and `PARAM_LOCALURL` use `format: uri-reference` (relative URLs
  and `''` are valid values); `PARAM_EMAIL` has no `format`, since an invalid
  address is cleaned to `''`.
- Parameter defaults are documented as the value Moodle uses (`0`, not
  `"0"`; `true`, not `1`), and a default Moodle would reject is left out.
- A `VALUE_DEFAULT` scalar in a response is `required`: Moodle fills it in
  when the function leaves it out.
- A document narrowed by `?service=` or by the caller's scope declares only
  the tags its operations use, instead of every group on the site.
- Blank lines in descriptions are kept as paragraph breaks.
- The `token_deleted` event no longer carries the hash of the token in its
  record snapshot.
- A result structure with no required key is documented as an object or an
  empty list, which is what Moodle returns when there is nothing in it.
- The viewer fits a phone screen.

## [1.0.0]

First release.

### Added

- An OpenAPI 3.1 document generated from the site's own `external_functions`
  catalog, served from `admin/tool/openapi/openapi.php` as JSON or YAML, with
  `?version=3.0` for consumers that cannot read 3.1 and `?service=` to narrow
  it to one external service.
- Four independent access methods, composed with OR and all off on a fresh
  install: Moodle session, IP allowlist, tokens issued by this plugin, and
  reuse of an existing Moodle webservice token. Each can be limited to a
  chosen list of functions; a plugin token can also be limited by IP the way
  a core webservice token can.
- An admin area under Admin tools with an access control page (a switch and,
  where there is something to configure, a cog per method) and a
  documentation page (viewer, downloads, cache purge).
- An interactive viewer built on a bundled Swagger UI, whose Try it out
  sends requests to Moodle's real REST endpoint.
- Operations grouped by plugin, and core's own functions grouped by
  subsystem rather than collapsed into a single `moodle` group.
- Tokens are hashed, shown once at creation, deleted outright rather than
  flagged, and their creation and deletion are recorded in the site log.
- A privacy provider: the issuing administrator is exported without the
  token itself, and a deletion request detaches the token instead of
  destroying a credential still in use.
- Spanish, Portuguese, Italian and French translations.
- An hourly scheduled task that rebuilds the cached catalog, so no request
  pays the cost of building it.
- A plugin icon.
- Documentation under `docs/`: quick start, installation, one page per
  feature, an endpoint reference, automation from a pipeline, troubleshooting
  and development notes.

### Changed

- CI runs the test matrix on pull requests only. `CI complete` is the
  required status check on the protected branches, so a push to one is always
  an already-tested merge; `release.yml` still runs on push and decides
  whether to tag a release.
