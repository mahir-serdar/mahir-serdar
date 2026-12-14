# Dynamic form placeholders — sanitized source-derived adaptation

This example is adapted from the original Nivora Form PlaceholderParser, retaining the original placeholder substitution and nested form-field traversal structure. It is not an unchanged production file. The original class is kept private.

## What it demonstrates

- Extract named field values from nested form rows.
- Map explicitly selected options to labels or values.
- Replace placeholders in a single pass, leaving unknown placeholders intact.
- Enumerate available placeholder names.

## Security and adaptation decisions

The original Eloquent FormValue / Form dependencies and meeting-specific attributes are removed. The input is a synthetic array, not a production schema or actual form submission. Names are restricted to ASCII identifiers; malformed groups and rows are ignored. Selection requires boolean true (the original checked existence of the selected key). Non-scalar values are normalized; duplicate names use the last value, preserving the original assignment behavior.

The original bold markup conversion and raw HTML output are excluded. parse() returns plain text only; parseHtmlText() escapes the entire result for an HTML text node, not attributes, URLs, scripts, CSS or rich HTML. Callers must enforce input size limits, authorization, and appropriate output context. JSON encoding can throw for unsupported array values. No user-supplied markup is trusted.

## Run

PHP 8.2+; no external dependencies.

```sh
php test.php
```

Thirteen synthetic checks cover selection semantics, escaping, unknown keys, zero, arrays and malformed rows. The test and adaptation are newly prepared for portfolio publication; the original full form engine is not included. No additional license is granted.

[Project overview](../README.md)
