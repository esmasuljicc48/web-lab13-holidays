# Public Holidays

![CI](https://github.com/farisomanovic/web-lab13-holidays/actions/workflows/ci.yml/badge.svg)

**Live:** PASTE-LIVE-LINK-HERE

Shows the public holidays of a chosen country and year. The page calls our own PHP endpoint
(`/api/holidays.php`), which gets the data from the [Nager.Date](https://date.nager.at/) API.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- Railway builds the `Dockerfile` and deploys `main` only after the CI checks are green (*Wait for CI*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

PASTE-RED-RUN-LINK-HERE
