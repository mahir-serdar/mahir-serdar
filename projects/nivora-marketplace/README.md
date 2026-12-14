# Nivora Marketplace

**Engineering focus:** Commerce integration and operations

A commerce operations application combining marketplace administration, inventory and business integration workflows.

## Technology

PHP, Laravel 11, Livewire 3, SQL. Versions describe the reviewed source manifest where applicable; they are not claims of current support.

## Functional scope

- Marketplace order and product workflows.
- warehouse and stock management.
- procurement.
- accounting and invoice mapping.
- role-based administration.

## Engineering perspective

Integration DTOs and mappers form a boundary between commerce workflows and external business systems. The earlier Marketplace repository is part of the same project family.

## Portfolio scope

Client-specific implementation, accounting records, partner API configuration, bundled dependencies and commercial assets are excluded.

This page is a public engineering overview, not an installable application or a claim that all features have been independently tested. No source-code license is granted by this page.

## Original-source sample

[Sales movement normalization DTO](sample/README.md) — original integration adapter with synthetic tests. Demonstrates field mapping, fallback behavior and serialization; limitations of legacy monetary arithmetic and runtime data handling are documented.

## Standalone reference example

[Inventory movement rules](reference/README.md) — newly written AI-assisted illustration with synthetic tests. It is not extracted production code.

[Back to portfolio](../README.md) · [Mahir Serdar](https://github.com/mahir-serdar)
