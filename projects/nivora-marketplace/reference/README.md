# Inventory movement rules

This is a newly written, AI-assisted illustrative portfolio reference, not an excerpt of the private implementation or evidence of historical authorship. It uses invented examples and no private source, client data, provider configuration or third-party package. The complete product remains private.

A pure integer stock calculation for receipts, shipments and returns with input, insufficient-stock and overflow guards. Nine test cases cover normal and boundary behavior. This is not the production inventory engine: persistence, concurrency, reservations and idempotency are outside its scope.

## Run locally

PHP 8.2 or later; no Composer dependencies, database or network access required.

```sh
php -l Inventory.php
php test.php
```

[Source](Inventory.php) · [Tests](test.php) · [Public CI](https://github.com/mahir-serdar/mahir-serdar/actions/workflows/php-reference.yml) · [Project overview](../README.md)
