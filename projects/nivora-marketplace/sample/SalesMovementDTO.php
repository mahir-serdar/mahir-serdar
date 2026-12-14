<?php

namespace App\Integrations\Netsis\DTO;

/**
 * Netsis Satış Hareket DTO
 * Satış faturası hareketi bilgilerini içerir
 */
class SalesMovementDTO
{
    public $documentNumber;      // Belge numarası
    public $documentDate;         // Belge tarihi
    public $documentType;         // Belge tipi (SATIS_FATURASI, etc)
    public $customerCode;         // Müşteri kodu
    public $customerName;         // Müşteri adı
    public $productCode;          // Ürün kodu
    public $productName;          // Ürün adı
    public $quantity;             // Miktar
    public $unitPrice;            // Birim fiyat
    public $totalAmount;          // Toplam tutar
    public $currency;             // Para birimi
    public $warehouse;            // Depo
    public $lineNumber;           // Satır numarası
    public $status;               // Durum
    public $description;          // Açıklama
    public $createdAt;            // Oluşturma tarihi
    public $updatedAt;            // Güncelleme tarihi

    /**
     * Array'dan DTO oluştur
     */
    public static function fromArray(array $data): self
    {
        $dto = new self();
        
        // Netsis API belge numarası alanı bulunuyor
        // API'den gelen raw veri incelenerek doğru field bulunmalı
        // Şimdilik mevcut field'leri deniyoruz:
        $dto->documentNumber = $data['REF'] ?? 
                              $data['Ref'] ?? 
                              $data['reference'] ?? 
                              $data['Belge_No'] ?? 
                              $data['Hareket_No'] ??
                              $data['FisNo'] ??
                              $data['Stok_Kodu'] ?? null;
        
        $dto->documentDate = $data['Sthar_Tarih'] ?? $data['Tarih'] ?? null;
        $dto->documentType = $data['Sthar_Gckod'] ?? $data['Tip'] ?? null;
        $dto->customerCode = $data['CariKodu'] ?? $data['Cari_Kod'] ?? null;
        $dto->customerName = $data['CariAdi'] ?? $data['Cari_Adi'] ?? null;
        $dto->productCode = $data['Stok_Kodu'] ?? $data['Urun_Kodu'] ?? null;
        $dto->productName = $data['Stok_Adi'] ?? $data['Urun_Adi'] ?? null;
        
        // Primary quantity from Sthar_Gcmik, fallback to alternative
        $quantity = $data['Sthar_Gcmik'] ?? $data['Sthar_Gcmik2'] ?? $data['Miktar'] ?? 0;
        $dto->quantity = (float)$quantity;
        
        // Unit price - use Sthar_Nf (Normal Fiyat/Normal Price), fallback to Sthar_Bf (Bedel Fiyatı/Cost Price)
        $unitPrice = $data['Sthar_Nf'] ?? $data['Sthar_Bf'] ?? $data['Birim_Fiyat'] ?? 0;
        $dto->unitPrice = (float)$unitPrice;
        
        // Total amount = quantity * unit price
        $dto->totalAmount = $dto->quantity * $dto->unitPrice;
        
        $dto->currency = $data['Sthar_Dovtip'] ?? $data['Para_Birimi'] ?? 'TRY';
        $dto->warehouse = $data['DEPO_KODU'] ?? $data['Depo_Kodu'] ?? null;
        $dto->lineNumber = $data['Sira'] ?? $data['Satir_No'] ?? null;
        $dto->status = $data['OnayTipi'] ?? $data['Durum'] ?? null;
        $dto->description = $data['Sthar_Aciklama'] ?? $data['Aciklama'] ?? null;
        $dto->createdAt = $data['Sthar_Tarih'] ?? null;
        $dto->updatedAt = null;
        
        return $dto;
    }

    /**
     * DTO'yu array'e dönüştür
     */
    public function toArray(): array
    {
        return [
            'documentNumber' => $this->documentNumber,
            'documentDate' => $this->documentDate,
            'documentType' => $this->documentType,
            'customerCode' => $this->customerCode,
            'customerName' => $this->customerName,
            'productCode' => $this->productCode,
            'productName' => $this->productName,
            'quantity' => $this->quantity,
            'unitPrice' => $this->unitPrice,
            'totalAmount' => $this->totalAmount,
            'currency' => $this->currency,
            'warehouse' => $this->warehouse,
            'lineNumber' => $this->lineNumber,
            'status' => $this->status,
            'description' => $this->description,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }

    /**
     * JSON'a dönüştür
     */
    public function toJson(): string
    {
        return json_encode($this->toArray(), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
}
