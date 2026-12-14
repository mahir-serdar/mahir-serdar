# Role-based workflow transitions

This is a newly written, AI-assisted illustrative portfolio reference, not an excerpt of the private implementation or evidence of historical authorship. It uses invented examples and no private source, client data, provider configuration or third-party package. The complete product remains private.

A small typed state machine demonstrating a generic author/reviewer approval flow. Every stage/role combination is covered by 18 test cases. This is not the GINO authorization matrix and does not enforce tenant isolation, ownership or persistence.

## Run locally

PHP 8.2 or later; no Composer dependencies, database or network access required.

```sh
php -l Workflow.php
php test.php
```

[Source](Workflow.php) · [Tests](test.php) · [Public CI](https://github.com/mahir-serdar/mahir-serdar/actions/workflows/php-reference.yml) · [Project overview](../README.md)
