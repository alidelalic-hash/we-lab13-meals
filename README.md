# Meal Search

![CI](https://github.com/alidelalic-hash/we-lab13-meals/actions/workflows/ci.yml/badge.svg)

**Live:** https://we-lab13-meals.up.railway.app   

Search for a meal by name and see its category, area and picture. Data comes from the public TheMealDB API.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- <Railway | Render> : Render
  (Railway: *Wait for CI* · Render: *Auto-Deploy: After CI Checks Pass*).
- `/api/health.php` shows which commit is live.

## Red run (not deployed)

https://github.com/alidelalic-hash/we-lab13-meals/actions/runs/52779806300
