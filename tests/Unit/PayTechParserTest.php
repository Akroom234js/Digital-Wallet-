<?php

use App\Wallet\Exceptions\InvalidTransactionLineException;
use App\Wallet\Parsers\PayTechParser;

test('parses exact PayTech sample line with decimal comma, yyyyMMdd date, and key-value pairs', function () {
    $parser = new PayTechParser;

    $line = '20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81';
    $tx = $parser->parse($line);

    expect($tx->date)->toBe('2025-06-15')
        ->and($tx->amountMinor)->toBe(15650)
        ->and($tx->reference)->toBe('202506159000001')
        ->and($tx->metadata)->toBe([
            'note' => 'debt payment march',
            'internal_reference' => 'A462JE81',
        ]);
});

test('rejects malformed PayTech transaction line', function () {
    $parser = new PayTechParser;

    $parser->parse('invalid-paytech-line');
})->throws(InvalidTransactionLineException::class);
