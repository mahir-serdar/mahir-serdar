# Escaped template rendering

This is a newly written, AI-assisted illustrative portfolio reference, not an excerpt of the private implementation or evidence of historical authorship. It uses invented examples and no private source, client data, provider configuration or third-party package. The complete product remains private.

A small renderer for plain-text placeholders in an HTML text fragment. Seven test cases cover escaping, zero, unknown fields, invalid types and non-recursive replacement. It is not intended for URL, JavaScript, attribute or trusted rich-HTML contexts.

## Run locally

PHP 8.2 or later; no Composer dependencies, database or network access required.

```sh
php -l Template.php
php test.php
```

[Source](Template.php) · [Tests](test.php) · [Public CI](https://github.com/mahir-serdar/mahir-serdar/actions/workflows/php-reference.yml) · [Project overview](../README.md)
