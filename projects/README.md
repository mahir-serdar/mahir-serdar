# Additional engineering projects

Selected case studies from my software engineering portfolio. These nine repository overviews describe related product families and legacy implementations as well as newer work. They are not nine independent commercial products. The underlying repositories remain private.

| Project | Focus | Technology |
| --- | --- | --- |
| [GCN Vision / GINO — overview and code sample](gcn-vision/README.md) | Enterprise AI and knowledge workflows | PHP, Laravel 12, React 19, Next.js 16, Docker |
| [Document Scanner Service — overview and code sample](document-scanner-service/README.md) | On-premise document extraction API | Python, FastAPI, Pydantic, OpenCV, Tesseract, Docker |
| [Marketplace — shared original code](marketplace/README.md) | Multi-channel commerce operations | PHP, Laravel 11, Livewire 3, SQL |
| [Nivora ERP — source-derived sample](nivora-erp/README.md) | Modular enterprise resource planning | PHP 8.2, Laravel 11, SQL |
| [Nivora Marketplace — overview and code sample](nivora-marketplace/README.md) | Commerce integration and operations | PHP, Laravel 11, Livewire 3, SQL |
| [Nivora Form — source-derived sample](nivora-form/README.md) | Digital forms and workflow management | PHP 8.2, Laravel 11, SQL |
| [EOS — Management Backend — code sample](eos-app/README.md) | Property and workforce administration | PHP 8.1, Laravel 10, Laravel Passport, SQL |
| [EOS — Customer Mobile — Dart sample](eos-mobil-customer/README.md) | Mobile customer workflows | Flutter, Dart, Firebase, REST APIs |
| [EOS — Employee Mobile — Dart sample](eos-mobil-employee/README.md) | Mobile operational workflows | Flutter, Dart, Firebase, REST APIs |

## Original-source samples

- [AI output validation result contract](gcn-vision/sample/README.md)
- [Document normalization](document-scanner-service/sample/README.md)
- [Sales movement normalization DTO](nivora-marketplace/sample/README.md) — identical source verified in both commerce repositories.
- [Survey API compatibility and validation adapters](eos-app/sample/README.md)

## Source-derived adaptations

- [Dynamic form placeholder parser](nivora-form/sample/README.md) — sanitized adaptation of original code, not an unchanged production file.

- [ERP menu preference](nivora-erp/sample/README.md)
- [Customer survey question adapter](eos-mobil-customer/sample/README.md)
- [Employee task classification and missing-item adapter](eos-mobil-employee/sample/README.md)

## Standalone reference examples

The following AI-assisted illustrative examples are newly written, not extracted production code. They are independently testable using PHP without external services.

- [Workflow transitions](gcn-vision/reference/README.md)
- [Inventory movements](nivora-marketplace/reference/README.md) (shared commerce project family)
- [Escaped template rendering](nivora-form/reference/README.md)

[Main profile](../README.md)
