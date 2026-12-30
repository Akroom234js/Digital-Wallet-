<?php

declare(strict_types=1);

return [
    'ingestion_enabled' => (bool) env('WALLET_INGESTION_ENABLED', true),
    'default_currency' => env('WALLET_DEFAULT_CURRENCY', 'SAR'),
    'import_chunk_size' => (int) env('WALLET_IMPORT_CHUNK_SIZE', 500),
];
