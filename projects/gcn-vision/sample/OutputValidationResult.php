<?php

namespace App\Modules\Gino\Services\Validation;

/**
 * Post-guardrail / output validation sonucu.
 * LLM çıktısının domain uyumu, retrieval desteği ve risk değerlendirmesi.
 */
class OutputValidationResult
{
    public const ACTION_PASS = 'pass';
    public const ACTION_WARN = 'warn';
    public const ACTION_CONSTRAIN = 'constrain';
    public const ACTION_BLOCK = 'block';

    public function __construct(
        public readonly string $action = self::ACTION_PASS,
        public readonly array $violations = [],
        public readonly float $domainAdherence = 1.0,
        public readonly float $retrievalSupport = 1.0,
        public readonly ?string $warningMessage = null,
        public readonly ?string $constrainedContent = null,
        public readonly array $metadata = [],
    ) {}

    public function isClean(): bool
    {
        return $this->action === self::ACTION_PASS && empty($this->violations);
    }

    public function toArray(): array
    {
        return [
            'action' => $this->action,
            'violations' => $this->violations,
            'domain_adherence' => $this->domainAdherence,
            'retrieval_support' => $this->retrievalSupport,
            'warning_message' => $this->warningMessage,
            'is_clean' => $this->isClean(),
            'metadata' => $this->metadata,
        ];
    }
}
