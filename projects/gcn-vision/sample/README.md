# AI output validation result contract

This standalone sample contains an unchanged original PHP class extracted from GCN Vision / GINO, with newly authored synthetic tests and documentation. It demonstrates the data contract used to communicate post-generation validation outcomes, not the validation engine itself.

## Design

- Four outcome labels: pass, warn, constrain, block.
- Readonly result properties for action, violations, domain adherence and retrieval support.
- Explicit clean-result predicate.
- Array representation for downstream consumers.

## Run locally

PHP 8.1 or newer; no Composer packages, API keys, database, or external services.

```sh
php -l OutputValidationResult.php
php test.php
```

The test script executes 12 checks against synthetic values. Repository CI uses PHP 8.2 or newer.

## Boundaries

The object does not compute scores, enforce action values or score ranges, validate metadata, or implement guardrail policy. It does not establish model safety or factual grounding. Readonly properties do not imply deep immutability of arbitrary objects stored within arrays. The current array representation omits constrained content; the property remains accessible directly. Other fields may carry sensitive runtime data and must be reviewed by callers before logging or external serialization.

Only the result contract is included. Production prompts, thresholds, retrieval implementation, credentials, customer data and private repository history are excluded. The original application remains private; this is not a complete installable AI platform.

Copyright remains with the rights holder; no additional source-code license is granted here.

[Project overview](../README.md)
