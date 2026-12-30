# Meal Search

![CI](https://github.com/alidelalic-hash/we-lab13-meals/actions/workflows/ci.yml/badge.svg)

**Live:** https://<your-app>.up.railway.app   <!-- or https://<your-app>.onrender.com -->

Search for a meal by name and see its category, area and picture. Data comes from the public TheMealDB API.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- <Railway | Render> builds the `Dockerfile` and deploys `main` only after the CI checks are green
  (Railway: *Wait for CI* · Render: *Auto-Deploy: After CI Checks Pass*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

<paste the link of the red run here>
