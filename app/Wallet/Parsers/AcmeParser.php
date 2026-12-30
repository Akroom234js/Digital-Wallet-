<?php

declare(strict_types=1);

namespace App\Wallet\Parsers;

use App\Wallet\Data\ParsedTransaction;
use App\Wallet\Exceptions\InvalidTransactionLineException;

final class AcmeParser implements TransactionLineParser
{
    public function parse(string $line): ParsedTransaction
    {
        $trimmed = trim($line);
        $parts = explode('//', $trimmed);

        if (count($parts) !== 3) {
            throw new InvalidTransactionLineException("Malformed Acme line: '{$trimmed}'.");
        }

        [$rawAmount, $reference, $rawDate] = $parts;

        if ($reference === '') {
            throw new InvalidTransactionLineException("Missing Acme reference in line: '{$trimmed}'.");
        }

        return new ParsedTransaction(
            date: AmountParser::parseDate($rawDate),
            amountMinor: AmountParser::toMinorUnits($rawAmount),
            reference: $reference,
        );
    }
}
