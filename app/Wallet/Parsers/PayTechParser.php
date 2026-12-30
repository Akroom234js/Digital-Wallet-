<?php

declare(strict_types=1);

namespace App\Wallet\Parsers;

use App\Wallet\Data\ParsedTransaction;
use App\Wallet\Exceptions\InvalidTransactionLineException;

final class PayTechParser implements TransactionLineParser
{
    public function parse(string $line): ParsedTransaction
    {
        $trimmed = trim($line);
        $parts = explode('#', $trimmed);

        if (count($parts) < 3) {
            throw new InvalidTransactionLineException("Malformed PayTech line: '{$trimmed}'.");
        }

        [$dateAndAmount, $reference, $rawPairs] = $parts;

        if (! preg_match('/^(\d{8})(\d+,\d{2})$/', $dateAndAmount, $matches)) {
            throw new InvalidTransactionLineException("Invalid PayTech date/amount segment: '{$dateAndAmount}'.");
        }

        if ($reference === '') {
            throw new InvalidTransactionLineException("Missing PayTech reference in line: '{$trimmed}'.");
        }

        return new ParsedTransaction(
            date: AmountParser::parseDate($matches[1]),
            amountMinor: AmountParser::toMinorUnits($matches[2]),
            reference: $reference,
            metadata: $this->parseKeyValuePairs($rawPairs),
        );
    }

    /**تعليق توثيقي
     * @return array<string, string>
     */
    private function parseKeyValuePairs(string $rawPairs): array
    {
        if ($rawPairs === '') {
            return [];
        }

        $segments = explode('/', $rawPairs);
        $metadata = [];
        $count = count($segments);

        for ($i = 0; $i + 1 < $count; $i += 2) {
            $key = $segments[$i];
            if ($key === '') {
                continue;
            }

            $metadata[$key] = $segments[$i + 1];
        }

        return $metadata;
    }
}
