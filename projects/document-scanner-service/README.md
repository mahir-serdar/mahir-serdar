# Document Scanner Service

**Engineering focus:** On-premise document extraction API

A containerized service for converting supported document inputs into structured extraction responses.

## Technology

Python, FastAPI, Pydantic, OpenCV, Tesseract, Docker. Versions describe the reviewed source manifest where applicable; they are not claims of current support.

## Functional scope

- Extractor registry.
- MRZ and OCR processing.
- normalized document contracts.
- standardized success/error envelopes.
- automated parser and pipeline tests.

## Engineering perspective

The processing code separates input handling, preprocessing, extraction, normalization and API response handling. The project focuses on extracting fields, not verifying identities.

## Portfolio scope

No document images, personal records, raw MRZ fixtures or deployment settings are published. The full application remains private. Extraction is not identity verification or fraud detection.

## Source sample

[Inspect the Python normalization modules and tests](sample/README.md). This independently testable excerpt demonstrates the structured output boundary without exposing a live API or document data.

This page is a public engineering overview, not an installable application or a claim that all features have been independently tested. No source-code license is granted by this page.

[Back to portfolio](../README.md) · [Mahir Serdar](https://github.com/mahir-serdar)
