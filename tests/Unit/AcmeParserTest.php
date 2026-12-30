<?php

use App\Wallet\Exceptions\InvalidTransactionLineException;
use App\Wallet\Parsers\AcmeParser;

test('parses exact Acme sample line with decimal comma and yyyyMMdd date', function () {
    $parser = new AcmeParser;

    $line = '156,50//202506159000001//20250615';
    $tx = $parser->parse($line);

    expect($tx->date)->toBe('2025-06-15')
        ->and($tx->amountMinor)->toBe(15650)
        ->and($tx->reference)->toBe('202506159000001')
        ->and($tx->metadata)->toBe([]);
});

test('rejects malformed Acme transaction line', function () {
    $parser = new AcmeParser;

    $parser->parse('156.50//only-two');
})->throws(InvalidTransactionLineException::class);
