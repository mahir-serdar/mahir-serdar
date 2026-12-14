# Sales movement normalization — original integration DTO

This isolated sample contains an unchanged original PHP data transfer object from Nivora Marketplace's Netsis integration, with newly written synthetic tests and documentation. It maps alternate response field names into a stable sales-movement representation, calculates a line amount and serializes to array/JSON. No live API request, customer record, credential, endpoint or deployment configuration is included.

## Run

PHP 8.2+; no Composer packages, database or network access needed.

```sh
php -l SalesMovementDTO.php
php test.php
```

The test script covers 23 checks for precedence, fallback fields, numeric coercion, defaults, zero values, Unicode and serialization.

## Limitations

This is a legacy adapter, not a verified provider contract or production-ready financial calculation. It accepts untyped public fields and casts quantities and prices to binary floats, without validating numeric formats, ranges or precision. Amounts are not tax-inclusive or currency-converted; exact monetary arithmetic and explicit rounding rules should be used in financial processing. Currency may be a provider code or a string and defaults to TRY; this is historical behavior, not a universal rule. Its fallback document identifier may resolve to a product code and therefore must not be used as a unique invoice identifier without validation. JSON serialization assumes valid UTF-8. Runtime payloads may contain personal or commercial data: do not log or publish actual responses.

No third-party API specification or SDK is redistributed. The field mappings are shown as implemented by the adapter, not asserted to be current or complete. The full application remains private. No additional source-code license is granted.

[Project overview](../README.md)
