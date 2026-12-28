# Contributing to OpenAPI documentation

Thank you for helping improve this plugin. Contributions are accepted under the repository's
[GNU GPL v3 or later license](LICENSE).

## Before you start

- Open a pull request directly for a small correction, isolated bug fix or test-only improvement.
- Discuss larger features, behavioral changes and architectural work before investing in an implementation.
- Report vulnerabilities through GitHub's private security advisory interface. Never put credentials, tokens,
  personal data or sensitive Moodle logs in a public issue.

## Branches

| Branch | Moodle | Releases |
|---|---|---|
| `main` | 5.3 | `X.Y.Z-m503` |
| `MOODLE_405_STABLE` | 4.5 to 5.2 | `X.Y.Z-m405` |

A change that applies to both lines is made on both, with one pull request per branch.

## Development workflow

1. Branch from `main`, or from `MOODLE_405_STABLE` for the older line.
2. Follow the [Moodle coding style](https://moodledev.io/general/development/policies/codingstyle) and document
   every public API.
3. Add or update PHPUnit coverage whenever behavior changes. A fix comes with a test that fails without it.
4. Keep the language packs (`lang/en`, `es`, `fr`, `it` and `pt`) in step, with their keys in alphabetical order.
5. Rebuild and commit `amd/build/` (`npx grunt amd`) whenever a module under `amd/src/` changes.
6. Update the README, the changelog and the documentation under `docs/` when public behavior changes.
7. Open a pull request. The required `CI complete` check must pass before merge.

## Local installation

The checkout directory must be named `openapi`.

```bash
# Moodle 4.5 and 5.0.
git clone https://github.com/didactika/moodle-tool_openapi.git /path/to/moodle/admin/tool/openapi

# Moodle 5.1 and later.
git clone https://github.com/didactika/moodle-tool_openapi.git /path/to/moodle/public/admin/tool/openapi
```

Visit **Site administration > Notifications** or run Moodle's CLI upgrade after adding the plugin.

## Required checks

Run them from the Moodle root, adjusting the plugin path for Moodle 5.1 and later:

```bash
vendor/bin/phpunit --testsuite tool_openapi_testsuite
vendor/bin/phpcs --standard=moodle admin/tool/openapi
```

The pull request workflow runs the complete `moodle-plugin-ci` matrix on PostgreSQL and MariaDB.

## Commit messages

Use [Conventional Commits](https://www.conventionalcommits.org/) with a short imperative summary.
