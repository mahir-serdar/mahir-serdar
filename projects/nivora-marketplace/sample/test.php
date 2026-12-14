<?php
declare(strict_types=1);

require __DIR__ . '/SalesMovementDTO.php';

use App\Integrations\Netsis\DTO\SalesMovementDTO;

$count = 0;
function check(bool $condition, string $message): void
{
    global $count;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    ++$count;
}

$primary = SalesMovementDTO::fromArray([
    'REF' => 'DEMO-DOC-1', 'Ref' => 'DEMO-IGNORED',
    'Sthar_Tarih' => '2025-01-01', 'Tarih' => '2025-02-01',
    'CariKodu' => 'DEMO-CUSTOMER', 'CariAdi' => 'Synthetic müşteri',
    'Stok_Kodu' => 'DEMO-PRODUCT',
    'Sthar_Gcmik' => '2.5', 'Miktar' => '99',
    'Sthar_Nf' => '12.4', 'Sthar_Bf' => '99',
    'Sthar_Dovtip' => 1, 'DEPO_KODU' => 42,
]);
check($primary->documentNumber === 'DEMO-DOC-1', 'Primary document reference');
check($primary->documentDate === '2025-01-01', 'Primary date');
check($primary->customerCode === 'DEMO-CUSTOMER', 'Customer mapping');
check($primary->productCode === 'DEMO-PRODUCT', 'Product mapping');
check($primary->quantity === 2.5, 'Quantity coercion');
check($primary->unitPrice === 12.4, 'Unit price precedence');
check(abs($primary->totalAmount - 31.0) < 1e-9, 'Calculated amount');
check($primary->currency === 1, 'Currency code retained');
check($primary->warehouse === 42, 'Warehouse mapping');
check($primary->updatedAt === null, 'No updated timestamp inferred');
check(json_decode($primary->toJson(), true, 512, JSON_THROW_ON_ERROR) == $primary->toArray(), 'JSON round trip');
check(str_contains($primary->toJson(), 'müşteri'), 'Unicode JSON');

$fallback = SalesMovementDTO::fromArray([
    'REF' => null, 'Belge_No' => 'DEMO-DOC-2',
    'Cari_Kod' => 'DEMO-FALLBACK', 'Urun_Kodu' => 'DEMO-SKU',
    'Miktar' => 3, 'Birim_Fiyat' => 4.5,
    'Para_Birimi' => 'EUR', 'Depo_Kodu' => 5,
]);
check($fallback->documentNumber === 'DEMO-DOC-2', 'Null reference uses fallback');
check($fallback->customerCode === 'DEMO-FALLBACK', 'Fallback customer');
check($fallback->productCode === 'DEMO-SKU', 'Fallback product');
check($fallback->quantity === 3.0 && $fallback->unitPrice === 4.5, 'Fallback amounts');
check($fallback->totalAmount === 13.5, 'Fallback calculation');
check($fallback->currency === 'EUR' && $fallback->warehouse === 5, 'Fallback currency and warehouse');

$empty = SalesMovementDTO::fromArray([]);
check($empty->documentNumber === null && $empty->customerCode === null, 'Missing identifiers');
check($empty->quantity === 0.0 && $empty->unitPrice === 0.0, 'Missing numeric defaults');
check($empty->totalAmount === 0.0 && $empty->currency === 'TRY', 'Legacy total and currency defaults');

$zero = SalesMovementDTO::fromArray(['Sthar_Gcmik' => 0, 'Miktar' => 7, 'Sthar_Nf' => 0, 'Birim_Fiyat' => 8]);
check($zero->quantity === 0.0 && $zero->unitPrice === 0.0, 'Zero is not treated as absent');
check($zero->totalAmount === 0.0, 'Zero total');
echo "$count checks passed\n";
