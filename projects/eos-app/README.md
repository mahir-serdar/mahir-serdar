# EOS — Management Backend

**Engineering focus:** Property and workforce administration

A management backend supporting residential operations and companion mobile clients.

## Technology

PHP 8.1, Laravel 10, Laravel Passport, SQL. Versions describe the reviewed source manifest where applicable; they are not claims of current support.

## Functional scope

- Site and apartment records.
- customer and employee administration.
- announcements and messages.
- surveys and tasks.
- financial transactions and reports.

## Engineering perspective

The codebase contains administrative controllers and a separate API controller layer for mobile-facing workflows. It is related to the EOS customer and employee mobile applications.

## Portfolio scope

The legacy backend is described for portfolio review only. Resident records, financial data, APKs, deployment settings and client-specific source remain private.

This page is a public engineering overview, not an installable application or a claim that all features have been independently tested. No source-code license is granted by this page.

## Original-source sample

[Survey API compatibility and validation-message adapters](sample/README.md) — two original helper files and one verbatim function excerpt with synthetic tests. Demonstrates legacy client-facing question-type mapping and validation-message normalization. The differing selection mappings and input limitations are documented; no complete API or financial workflow is included.

[Back to portfolio](../README.md) · [Mahir Serdar](https://github.com/mahir-serdar)
