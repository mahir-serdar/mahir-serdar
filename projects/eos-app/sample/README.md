# Survey API compatibility and validation-message adapters

Original legacy PHP helpers from EOS App, isolated for portfolio review. They show a small boundary between form question definitions and client-facing representations, along with a validation-message list adapter. The two survey mappings are deliberately preserved as implemented, rather than silently unified.

## Source provenance

- `SurveyHelper.php` and `ValidatorHelper.php`: unchanged original files.
- `ApiSurveyType.php`: verbatim final function block extracted from the original API helper, with a PHP file header added. All unrelated database and user-data functions are excluded.
- `test.php` and this documentation: newly written for the portfolio.

## Run

PHP 8.2+; no Composer packages, database or network required.

```sh
php test.php
```

Fourteen synthetic checks cover the five supported inputs across both mappings and error-list shape, order, Unicode and empty cases.

## Design boundaries

The functions expose different legacy question-type vocabularies. In particular, `select` maps to singleOption in one helper and multipleOption in the other; tests preserve that discrepancy, not a claim that it is correct. Unknown keys are not handled and may generate PHP warnings; callers should validate against the supported set. The functions are global and conditionally declared; this is a historical implementation, not a recommended new API design.

The error helper consumes an object with an all() method; its tests use a synthetic stand-in, not a real Laravel MessageBag or HTTP controller. It returns an array, not encoded JSON. Runtime messages could contain sensitive input and must be reviewed before external disclosure.

No actual customer records, operational configuration, authentication code, full API routes or private history are included. No additional source-code license is granted.

[Project overview](../README.md)
