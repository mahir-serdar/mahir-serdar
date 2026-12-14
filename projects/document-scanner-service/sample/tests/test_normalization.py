import unittest
from core.contracts.parsed_document import ParsedDocumentData
from core.normalizers.document_normalizer import normalize

class NormalizerTest(unittest.TestCase):
    def test_passport_mapping(self):
        result = normalize(ParsedDocumentData(document_type="passport", fields={
            "passport_number": "SYNTHETIC", "name": "SAMPLE", "surname": "PERSON",
            "country": "ZZZ", "birth_date": "000101", "expiry_date": "400101",
        }, confidence=0.9))
        self.assertEqual(result.document_number, "SYNTHETIC")
        self.assertEqual(result.issuing_country, "ZZZ")
        self.assertEqual(result.confidence, 0.9)
        self.assertEqual(result.warnings, [])
        self.assertIsNone(result.raw_text)

    def test_partial_data_produces_warnings(self):
        result = normalize(ParsedDocumentData(document_type="passport"))
        self.assertIsNone(result.document_number)
        self.assertIn("passport_number not extracted", result.warnings)

    def test_generic_unknown_type(self):
        result = normalize(ParsedDocumentData(document_type="example", fields={"field": "sample"}))
        self.assertEqual(result.extra_fields, {"field": "sample"})
        self.assertTrue(result.warnings)

    def test_name_mapping(self):
        result = normalize(ParsedDocumentData(document_type="id_card", fields={"name": "SAMPLE PERSON", "surname": "PERSON"}))
        self.assertEqual(result.first_name, "SAMPLE")
        self.assertEqual(result.last_name, "PERSON")

if __name__ == "__main__":
    unittest.main()
