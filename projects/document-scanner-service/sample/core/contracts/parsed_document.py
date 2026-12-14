"""
Parsed Document Data Schema  (canonical location: core/contracts/)

Defines the normalized structured output produced by the extractor layer.
Every document-type-specific extractor returns a ParsedDocumentData instance
that is included in the ScanResponse under the ``parsed_data`` field.

Design notes:
  - ``fields`` is intentionally untyped (Dict[str, Any]) so that each
    extractor can expose whichever fields apply to its document type without
    a rigid shared schema.
  - ``confidence`` mirrors the OCR / source confidence that was available
    when extraction ran; it is carried through from the calling pipeline step.
  - ``parser_name`` lets API consumers know which extractor produced the
    result (useful for debugging and future routing decisions).
"""

from __future__ import annotations

from typing import Any, Dict, Optional

from pydantic import BaseModel, Field


class ParsedDocumentData(BaseModel):
    """
    Normalized output of a document field extraction pass.

    Produced by a concrete extractor (subclass of BaseExtractor) and included
    in ScanResponse.parsed_data when an extractor exists for the detected
    document type.
    """

    document_type: str = Field(
        description=(
            "Fine-grained document type as classified by the extractor "
            "(e.g. 'eu_id_card', 'passport').  May differ from the coarse "
            "pipeline classification stored in ScanResponse.document_type."
        )
    )
    fields: Dict[str, Any] = Field(
        default_factory=dict,
        description=(
            "Key-value map of extracted document fields.  Keys and value "
            "types depend on the extractor; missing fields are represented "
            "as None values rather than omitted keys, so callers can "
            "distinguish 'not found' from 'not applicable'."
        ),
    )
    confidence: float = Field(
        default=0.0,
        description=(
            "Confidence score in [0.0, 1.0] inherited from the OCR or source "
            "extraction stage.  Not independently computed by the extractor."
        ),
    )
    parser_name: Optional[str] = Field(
        default=None,
        description=(
            "Identifier of the extractor that produced this result "
            "(e.g. 'eu_id_card_extractor', 'passport_extractor').  "
            "Useful for tracing and debugging."
        ),
    )
