# Survey question adapter — Dart 3

A source-derived adaptation of EOS Customer's legacy survey.dart question-type conversion and selection initialization. Retains the four API-to-widget concepts and the original checkbox/radio selection behavior. Replaces generated-style mutable models with an enum, typed inputs, immutable selection list and explicit malformed-input handling. Omits site identifiers, survey descriptions, client-specific records, Flutter templates and configuration.

This is an isolated Dart model, not a Flutter app or a complete API contract. Unknown types map to unknown; unsupported identifiers or malformed lists throw FormatException. No network requests or actual survey responses are included. Original file provenance relies on the owner-confirmed rights and initial import history; generated-style boilerplate is not reproduced.

Dart 3, no packages. Run `dart analyze` and `dart run test.dart` from this directory. Thirteen synthetic checks. No additional license granted.

[Project overview](../README.md)
