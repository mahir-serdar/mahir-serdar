"""
Document Normalizer  (canonical location: core/normalizers/)

Maps raw ``ParsedDocumentData`` (produced by extractors in core/extractors/)
to the standardized ``NormalizedDocument`` contract
(defined in core/contracts/normalized_document.py).

Public API:
    normalize(parsed, raw_text)            — dispatch by document_type
    normalize_passport(parsed, raw_text)   — passport-specific mapping
    normalize_eu_id_card(parsed, raw_text) — EU ID card-specific mapping

Usage:
    from core.normalizers.document_normalizer import normalize

    normalized = normalize(parsed_data, raw_text=ocr_text)
    if normalized.warnings:
        logger.warning("Partial extraction: %s", normalized.warnings)

Field mapping summary:

    ParsedDocumentData.fields key      → NormalizedDocument field
    ─────────────────────────────────────────────────────────────
    Passport:
        passport_number                → document_number
        name  (given names)            → first_name
        surname                        → last_name
        nationality                    → nationality
        birth_date                     → date_of_birth
        expiry_date                    → expiry_date
        country  (issuing)             → issuing_country
        sex                            → extra_fields["sex"]

    EU ID card:
        id_number                      → document_number
        name  (full name)              → first_name  (given part)
        surname                        → last_name
        birth_date                     → date_of_birth
        expiry_date                    → expiry_date
        (issuing_country not extracted → None)
        (nationality not extracted     → None)

Warnings are generated for any standard field that could not be populated.
Warnings do not prevent a result being returned — they signal partial data.
"""

from __future__ import annotations

from typing import Any, Dict, List, Optional

from core.contracts.normalized_document import NormalizedDocument
from core.contracts.parsed_document import ParsedDocumentData


# ---------------------------------------------------------------------------
# Public dispatch
# ---------------------------------------------------------------------------


def normalize(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Map a ``ParsedDocumentData`` to a ``NormalizedDocument``.

    Dispatches to the appropriate per-document-type normalizer based on
    ``parsed.document_type``.  Falls back to a generic minimal result for
    unknown types.

    Args:
        parsed:   Raw extraction result from a concrete BaseExtractor.
        raw_text: The OCR or source text that was processed (optional).

    Returns:
        NormalizedDocument with all standard fields populated (or None),
        plus any extraction warnings.
    """
    doc_type = parsed.document_type

    if doc_type == "passport":
        return normalize_passport(parsed, raw_text)

    if doc_type in ("eu_id_card", "id_card"):
        return normalize_eu_id_card(parsed, raw_text)

    if doc_type in ("de_id_card", "fr_id_card", "nl_id_card"):
        return normalize_td1_id_card(parsed, raw_text)

    # Unrecognised type — return minimal result with a warning.
    return NormalizedDocument(
        document_type=doc_type,
        confidence=parsed.confidence,
        raw_text=raw_text,
        warnings=[
            f"no normalizer registered for document_type '{doc_type}'"
        ],
        extra_fields=dict(parsed.fields) if parsed.fields else {},
    )


# ---------------------------------------------------------------------------
# Per-document-type normalizers
# ---------------------------------------------------------------------------


def normalize_passport(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Map a passport ``ParsedDocumentData`` to ``NormalizedDocument``.

    Expects ``parsed.fields`` to contain the keys produced by
    ``MRZParser.parse_mrz()``:
        passport_number, name, surname, nationality,
        birth_date, sex, expiry_date, country

    Args:
        parsed:   ParsedDocumentData with document_type == "passport".
        raw_text: The OCR / MRZ text that was processed.

    Returns:
        NormalizedDocument with passport fields mapped to the standard keys.
    """
    fields: Dict[str, Any] = parsed.fields or {}
    warnings: List[str] = []

    document_number = fields.get("passport_number") or None
    first_name      = fields.get("name")            or None
    last_name       = fields.get("surname")          or None
    nationality     = fields.get("nationality")      or None
    date_of_birth   = fields.get("birth_date")       or None
    expiry_date     = fields.get("expiry_date")      or None
    issuing_country = fields.get("country")          or None

    # Sex is passport-specific — goes into extra_fields
    extra: Dict[str, Any] = {}
    sex = fields.get("sex")
    if sex is not None:
        extra["sex"] = sex

    # Collect warnings for missing standard fields
    if not document_number:
        warnings.append("passport_number not extracted")
    if not first_name and not last_name:
        warnings.append("name fields (first_name, last_name) not extracted")
    if not date_of_birth:
        warnings.append("date_of_birth not extracted")
    if not expiry_date:
        warnings.append("expiry_date not extracted")

    return NormalizedDocument(
        document_type=parsed.document_type,
        issuing_country=issuing_country,
        first_name=first_name,
        last_name=last_name,
        document_number=document_number,
        nationality=nationality,
        date_of_birth=date_of_birth,
        expiry_date=expiry_date,
        raw_text=raw_text,
        confidence=parsed.confidence,
        warnings=warnings,
        extra_fields=extra,
    )


def normalize_eu_id_card(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Map an EU ID card ``ParsedDocumentData`` to ``NormalizedDocument``.

    Expects ``parsed.fields`` to contain the keys produced by
    ``EuIdCardExtractor.extract()``:
        id_number, name, surname, birth_date, expiry_date

    The ``name`` field from the EU ID card extractor is the full name
    (e.g. "JOHN DOE").  ``first_name`` is derived by stripping the
    surname from the tail of the full name when possible.

    Args:
        parsed:   ParsedDocumentData with document_type == "eu_id_card".
        raw_text: The OCR text that was processed.

    Returns:
        NormalizedDocument with ID card fields mapped to the standard keys.
        ``issuing_country`` and ``nationality`` are always None because the
        EU ID card extractor does not extract them.
    """
    fields: Dict[str, Any] = parsed.fields or {}
    warnings: List[str] = []

    document_number = fields.get("id_number") or None
    last_name       = fields.get("surname")   or None
    full_name       = fields.get("name")      or None
    date_of_birth   = fields.get("birth_date") or None
    expiry_date     = fields.get("expiry_date") or None

    # Derive first_name from the full name field
    first_name = _derive_first_name(full_name, last_name)

    # Collect warnings for missing standard fields
    if not document_number:
        warnings.append("id_number not extracted")
    if not first_name and not last_name:
        warnings.append("name fields (first_name, last_name) not extracted")
    if not date_of_birth:
        warnings.append("date_of_birth not extracted")
    if not expiry_date:
        warnings.append("expiry_date not extracted")

    return NormalizedDocument(
        document_type=parsed.document_type,
        issuing_country=None,   # EU ID card extractor does not extract this
        first_name=first_name,
        last_name=last_name,
        document_number=document_number,
        nationality=None,       # EU ID card extractor does not extract this
        date_of_birth=date_of_birth,
        expiry_date=expiry_date,
        raw_text=raw_text,
        confidence=parsed.confidence,
        warnings=warnings,
        extra_fields={},
    )


def normalize_td1_id_card(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Shared normalizer for all TD1-format national identity cards.

    Introduced in Phase 21 to eliminate duplication across the growing set of
    TD1-based EU country normalizers (DE, FR, NL, …).  All TD1 ID card
    extractors (BaseTD1IdCardExtractor subclasses) produce the same field
    keys, so a single mapping function covers every country.

    Expected ``parsed.fields`` keys (from BaseTD1IdCardExtractor.extract()):
        id_number, name, surname, birth_date, expiry_date,
        nationality, issuing_country, sex

    Args:
        parsed:   ParsedDocumentData with any TD1 ID card document_type.
        raw_text: The OCR text that was processed.

    Returns:
        NormalizedDocument with all TD1 ID card fields mapped to standard keys.
        ``sex`` goes into extra_fields (document-specific field).
        ``issuing_country`` and ``nationality`` are populated when the TD1 MRZ
        path was used; both are None for OCR-only fallback results.
    """
    fields: Dict[str, Any] = parsed.fields or {}
    warnings: List[str] = []

    document_number  = fields.get("id_number")      or None
    last_name        = fields.get("surname")         or None
    first_name       = fields.get("name")            or None
    date_of_birth    = fields.get("birth_date")      or None
    expiry_date      = fields.get("expiry_date")     or None
    nationality      = fields.get("nationality")     or None
    issuing_country  = fields.get("issuing_country") or None

    extra: Dict[str, Any] = {}
    sex = fields.get("sex")
    if sex is not None:
        extra["sex"] = sex

    if not document_number:
        warnings.append("id_number not extracted")
    if not first_name and not last_name:
        warnings.append("name fields (first_name, last_name) not extracted")
    if not date_of_birth:
        warnings.append("date_of_birth not extracted")
    if not expiry_date:
        warnings.append("expiry_date not extracted")

    return NormalizedDocument(
        document_type=parsed.document_type,
        issuing_country=issuing_country,
        first_name=first_name,
        last_name=last_name,
        document_number=document_number,
        nationality=nationality,
        date_of_birth=date_of_birth,
        expiry_date=expiry_date,
        raw_text=raw_text,
        confidence=parsed.confidence,
        warnings=warnings,
        extra_fields=extra,
    )


def normalize_de_id_card(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Map a German national ID card ``ParsedDocumentData`` to ``NormalizedDocument``.

    Delegates to ``normalize_td1_id_card``; kept for backward compatibility
    and explicit documentation.

    Args:
        parsed:   ParsedDocumentData with document_type == "de_id_card".
        raw_text: The OCR text that was processed.

    Returns:
        NormalizedDocument produced by the shared TD1 normalizer.
    """
    return normalize_td1_id_card(parsed, raw_text)


def normalize_fr_id_card(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Map a French national ID card ``ParsedDocumentData`` to ``NormalizedDocument``.

    Delegates to ``normalize_td1_id_card`` — French CNI uses the same field
    structure as all TD1-based ID cards.

    Args:
        parsed:   ParsedDocumentData with document_type == "fr_id_card".
        raw_text: The OCR text that was processed.

    Returns:
        NormalizedDocument produced by the shared TD1 normalizer.
    """
    return normalize_td1_id_card(parsed, raw_text)


def normalize_nl_id_card(
    parsed: ParsedDocumentData,
    raw_text: Optional[str] = None,
) -> NormalizedDocument:
    """
    Map a Dutch national ID card ``ParsedDocumentData`` to ``NormalizedDocument``.

    Delegates to ``normalize_td1_id_card`` — Dutch Identiteitskaart uses the
    same field structure as all TD1-based ID cards.

    Args:
        parsed:   ParsedDocumentData with document_type == "nl_id_card".
        raw_text: The OCR text that was processed.

    Returns:
        NormalizedDocument produced by the shared TD1 normalizer.
    """
    return normalize_td1_id_card(parsed, raw_text)


# ---------------------------------------------------------------------------
# Private helpers
# ---------------------------------------------------------------------------


def _derive_first_name(
    full_name: Optional[str],
    last_name: Optional[str],
) -> Optional[str]:
    """
    Derive the first / given name from the full-name string.

    The EU ID card extractor stores the full name in ``name`` (e.g.
    "JOHN DOE") and the surname separately in ``surname``.  This helper
    strips the surname from the tail of the full name.

    Strategy:
      1. If full_name ends with last_name (case-insensitive), return the
         leading words as first_name.
      2. If last_name is absent but full_name has multiple words, return
         all-but-last as first_name.
      3. Fall back to the full_name itself when derivation is ambiguous.

    Args:
        full_name: The full name string ("JOHN DOE", "ANNA MARIA ERIKSSON").
        last_name: The extracted surname ("DOE", "ERIKSSON").

    Returns:
        Derived first name string, or None if full_name is absent.
    """
    if not full_name:
        return None

    parts = full_name.split()

    if last_name and len(parts) > 1:
        if parts[-1].upper() == last_name.upper():
            return " ".join(parts[:-1])

    # last_name absent or doesn't match tail: return all-but-last when
    # there are multiple words, otherwise the full name
    if len(parts) > 1:
        return " ".join(parts[:-1])

    return full_name
