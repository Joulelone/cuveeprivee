# Cuvée Privée — Local Drupal Setup

This repo includes a local Drupal 9 + Commerce setup using DDEV.

## Prerequisites

- Docker Desktop (running)
- DDEV (`ddev` CLI)

Install DDEV (macOS):
```bash
brew install ddev/ddev/ddev
```

## Quick Start

```bash
cd drupal
ddev start
```

Install PHP dependencies:
```bash
ddev exec composer --working-dir=app install
```

Install Drupal (first time only):
```bash
ddev exec ./app/vendor/bin/drush site:install -y \
  --account-name=admin \
  --account-pass=admin \
  --site-name="Cuvee Privee Local"
```

Enable required modules:
```bash
ddev exec ./app/vendor/bin/drush en -y jsonapi serialization basic_auth commerce
```

## Config Sync (shared)

Config sync lives in:
```
drupal/app/config/sync
```

Add this line to `drupal/app/web/sites/default/settings.php`:
```php
$settings['config_sync_directory'] = '../config/sync';
```

Import shared config:
```bash
ddev exec ./app/vendor/bin/drush cim -y
```

## Local URL

```
https://cuveeprivee.ddev.site
```

## Notes

- `settings.php` is intentionally not versioned (contains secrets).
- `vendor/` and Drupal core/contrib are ignored by Git; always run `composer install`.
- Change the admin password if you share the environment.
