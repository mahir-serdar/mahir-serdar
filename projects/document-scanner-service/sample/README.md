# Document Scanner Service — Normalization Sample

Selected original Python and Pydantic modules demonstrating the boundary between raw extractor output and normalized document records. This sample does not run OCR, verify identities, process real documents, or expose an API. Tests use invented placeholder data.

```sh
python -m venv .venv
.venv/bin/python -m pip install -r requirements.txt
.venv/bin/python -m unittest discover -s tests -v
```

The original module preserves raw text when explicitly supplied; this is not a recommendation to retain personal data. This portfolio sample deliberately does not include real identity records, document images, fixtures, settings, or deployment code. Source distribution rights and dependency checks are separate from functional tests.

Selected code is provided for portfolio review. No open-source license is granted. The standalone sample passed its private unit tests and dependency audit; see the public workflow for independent validation.
