<?php

declare(strict_types=1);

namespace App\Wallet\Data;

final readonly class ParsedTransaction
{
    /**
     * @param  array<string, string>  $metadata
     */
    public function __construct(
        public string $date,
        public int $amountMinor,
        public string $reference,
        public array $metadata = [],
    ) {}
}
