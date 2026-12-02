# CLI to create Files for CallingAllPapers

This CLI retrieves external resources and creates the files needed by callingallpapers.com

[![Scrutinizer Code Quality](https://scrutinizer-ci.com/g/joindin/callingallpapers-cli/badges/quality-score.png?b=master)](https://scrutinizer-ci.com/g/joindin/callingallpapers-cli/?branch=master)
[![CI](https://github.com/joindin/callingallpapers-cli/actions/workflows/ci.yml/badge.svg)](https://github.com/joindin/callingallpapers-cli/actions/workflows/ci.yml)
[![Coverage Status](https://coveralls.io/repos/github/joindin/callingallpapers-cli/badge.svg?branch=master)](https://coveralls.io/github/joindin/callingallpapers-cli?branch=master)

## Installation:

    composer create-project callingallpapers/cli [path]

alternate version:

    git clone https://github.com/joindin/callingallpapers_cli.git


## Usage

    # Install Composer dependencies (if not using `composer create-project` command
    composer install

    # Copy and customize the .ini file:
    cp config/callingallpapers.ini.dist config/callingallpapers.ini

    # List valid commands
    ./bin/callinallpapers list

## Configuration

Each setting comes from an environment variable first, then from
`config/callingallpapers.ini`. A command stops with an error when a setting
it needs is missing or empty.

| Variable | Ini key | Content |
|---|---|---|
| `CAP_EVENT_API_URL` | `event_api_url` | CfP endpoint of the API |
| `CAP_EVENT_API_TOKEN` | `event_api_token` | token for writing to the API |
| `CAP_TIMEZONEDB_TOKEN` | `timezonedb_token` | [TimezoneDB](https://timezonedb.com/register) key |
| `CAP_GITHUB_TOKEN` | `github.token` | GitHub token for `parseCfPs:confs.tech` |
| `CAP_MASTODON_INSTANCE` | `mastodon.instance` | Mastodon instance URL, e.g. `https://social.callingallpapers.com` |
| `CAP_MASTODON_TOKEN` | `mastodon.token` | access token of the Mastodon account |
| `CAP_SESSIONIZE_API_KEY` | `sessionize.apiKey` | key for `parseCfPs:sessionizeapi` |

## Container image

A version tag (`1.2.3`) builds `ghcr.io/joindin/callingallpapers-cli`. The
image runs `bin/callingallpapers`, so the command is the argument:

```sh
docker run --rm -e CAP_EVENT_API_TOKEN=… ghcr.io/joindin/callingallpapers-cli parseCfPs:confs.tech
```

## Development

Everything runs in the PHP 8.6 container from `compose.yml`:

```sh
docker compose run --rm --user "$(id -u):$(id -g)" php composer install
docker compose run --rm --user "$(id -u):$(id -g)" php composer tools-install
docker compose run --rm --user "$(id -u):$(id -g)" php composer test
docker compose run --rm --user "$(id -u):$(id -g)" php composer analyse
docker compose run --rm --user "$(id -u):$(id -g)" php composer cs
```

PHPUnit, PHPStan and PHP_CodeSniffer each have their own `composer.json` in
`.tools/<tool>/`, so they don't mix with the dependencies of the CLI.
`composer.json` itself has no dev dependencies.
