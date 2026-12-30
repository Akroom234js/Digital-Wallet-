<?php

declare(strict_types=1);

namespace App\Wallet\Parsers;

use App\Wallet\BankCode;
use App\Wallet\Exceptions\UnsupportedBankException;

final class ParserRegistry
{
    /**
     * @param  array<string, TransactionLineParser>|null  $parsers
     */
    public function __construct(private ?array $parsers = null)
    {
        $this->parsers ??= [
            BankCode::PayTech->value => new PayTechParser,
            BankCode::Acme->value => new AcmeParser,
        ];
    }

    public function resolve(BankCode|string $bank): TransactionLineParser
    {
        $key = $bank instanceof BankCode ? $bank->value : strtolower($bank);

        return $this->parsers[$key]
            ?? throw new UnsupportedBankException("Unsupported bank format: '{$key}'.");
    }
}
