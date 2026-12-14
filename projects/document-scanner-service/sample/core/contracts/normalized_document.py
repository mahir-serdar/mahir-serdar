"""
Normalized Document Output Contract  (canonical location: core/contracts/)

Defines the standardized output shape for any document extraction result,
regardless of document type (passport, EU ID card, future types) or the
specific extraction path that produced it.

This is the final consumer-facing contract — the consistent shape that API
responses, downstream data pipelines, and app layers can rely on.

Extraction flow:
    image
      → OCR / MRZ extraction           (app/services/)
      → ParsedDocumentData             (core/contracts/parsed_document.py)
      → NormalizedDocument             (this file, produced by core/normalizers/)

Design notes:
  - All identity fields are Optional[str] because OCR and MRZ extraction may
    not always produce every field, and missing data should be explicit (None)
    rather than absent.
  - ``warnings`` collects non-fatal extraction issues (e.g. a field that could
    not be extracted) so callers can distinguish a clean result from a partial
    one without inspecting individual fields.
  - ``extra_fields`` provides a typed escape hatch for document-specific values
    that do not map to the standard fields (e.g. sex for passports).
  - ``raw_text`` carries the original OCR text so downstream consumers can
    audit or re-process the extraction if needed.
"""

from __future__ import annotations

from typing import Any, Dict, List, Optional

from pydantic import BaseModel, Field


class NormalizedDocument(BaseModel):
    """
    Standardized, consumer-facing document extraction result.

    Produced by ``core/normalizers/document_normalizer.py`` from a raw
    ``ParsedDocumentData`` instance.  Every supported document type maps
    to this shape so that callers can handle results uniformly.
    """

    document_type: str = Field(
        description=(
            "Fine-grained document type (e.g. 'passport', 'eu_id_card').  "
            "Carried through from the extractor result."
        )
    )

    # ── Identity fields ────────────────────────────────────────────────

    issuing_country: Optional[str] = Field(
        default=None,
        description=(
            "ISO 3166-1 alpha-3 country code of the issuing authority.  "
            "For passports this is the country field from MRZ line 1.  "
            "None when not available from the document."
        ),
    )
    first_name: Optional[str] = Field(
        default=None,
        description="Given name(s) as extracted from the document.",
    )
    last_name: Optional[str] = Field(
        default=None,
        description="Family / surname as extracted from the document.",
    )
    document_number: Optional[str] = Field(
        default=None,
        description=(
            "Primary document identifier.  Passport number for passports, "
            "national ID number for ID cards."
        ),
    )
    nationality: Optional[str] = Field(
        default=None,
        description=(
            "ISO 3166-1 alpha-3 nationality code.  Populated from MRZ for "
            "passports; typically None for ID cards (not reliably present)."
        ),
    )
    date_of_birth: Optional[str] = Field(
        default=None,
        description=(
            "Date of birth as a raw string in the format found on the document "
            "(YYMMDD for MRZ, various formats for OCR).  Not normalised to ISO "
            "8601 in this phase."
        ),
    )
    expiry_date: Optional[str] = Field(
        default=None,
        description=(
            "Document expiry date as a raw string (same format note as "
            "date_of_birth)."
        ),
    )

    # ── Source / quality metadata ──────────────────────────────────────

    raw_text: Optional[str] = Field(
        default=None,
        description=(
            "The raw OCR or MRZ text that the extractor operated on.  "
            "Preserved for auditing and re-processing."
        ),
    )
    confidence: float = Field(
        default=0.0,
        description=(
            "Extraction confidence score in [0.0, 1.0] carried from the "
            "extractor.  0.95 for MRZ-backed passport results; OCR confidence "
            "for ID card results."
        ),
    )
    warnings: List[str] = Field(
        default_factory=list,
        description=(
            "Non-fatal extraction warnings.  A non-empty list signals that one "
            "or more fields could not be extracted.  The result may still be "
            "usable; callers should inspect individual None fields."
        ),
    )

    # ── Extensibility ─────────────────────────────────────────────────

    extra_fields: Dict[str, Any] = Field(
        default_factory=dict,
        description=(
            "Document-type-specific fields that do not map to the standard "
            "set above (e.g. 'sex' for passports).  Keyed by field name."
        ),
    )
