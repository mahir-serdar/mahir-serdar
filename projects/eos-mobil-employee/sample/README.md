# Task classification and missing-item adapter — Dart 3

Source-derived adaptation of EOS Employee's custom task category allowlist and MissingList class in legacy task.dart. Keeps the four supported categories and integer/string item-ID parsing, with enum fallback, explicit format errors and immutable fields. Preserves the asymmetric input name / output value mapping.

Excluded all personal and operational records, tokens, chat participants, payment models, generated/template code and the original raw payload logging. No actual task or inventory records included. This example does not implement permissions, task state transitions, network calls or full Flutter navigation. Source history includes owner-attributed commits; this is a newly prepared adaptation, not an unchanged file.

Dart 3, no external packages. Run `dart analyze` and `dart run test.dart`. Thirteen synthetic checks. No additional license granted.

[Project overview](../README.md)
