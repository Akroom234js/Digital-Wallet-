<?php

use App\Models\IncomingWebhook;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('imports PayTech webhook transactions and attaches them to the client', function () {
    $client = User::factory()->create();
    $payload = "20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81\n"
        .'20250616200,00#202506159000002#note/bonus';

    $response = $this->call(
        'POST',
        "/api/webhooks/paytech/{$client->id}",
        [],
        [],
        [],
        ['CONTENT_TYPE' => 'text/plain'],
        $payload,
    );

    $response->assertOk()
        ->assertJsonPath('status', 'processed')
        ->assertJsonPath('imported_count', 2);

    expect(Transaction::where('user_id', $client->id)->count())->toBe(2)
        ->and(IncomingWebhook::where('user_id', $client->id)->where('status', 'processed')->count())->toBe(1);
});

test('duplicate transactions reported twice have no effect on client list', function () {
    $client = User::factory()->create();
    $payload = '156,50//202506159000001//20250615';

    $this->call('POST', "/api/webhooks/acme/{$client->id}", [], [], [], ['CONTENT_TYPE' => 'text/plain'], $payload)
        ->assertOk();

    $this->call('POST', "/api/webhooks/acme/{$client->id}", [], [], [], ['CONTENT_TYPE' => 'text/plain'], $payload)
        ->assertOk();

    expect(Transaction::where('user_id', $client->id)->count())->toBe(1)
        ->and(Transaction::where('reference', '202506159000001')->first()->amount_minor)->toBe(15650);
});

test('stores incoming webhook without dropping it when ingestion is paused', function () {
    config()->set('wallet.ingestion_enabled', false);

    $client = User::factory()->create();
    $payload = '156,50//202506159000099//20250615';

    $response = $this->call(
        'POST',
        "/api/webhooks/acme/{$client->id}",
        [],
        [],
        [],
        ['CONTENT_TYPE' => 'text/plain'],
        $payload,
    );

    $response->assertStatus(202)
        ->assertJsonPath('status', 'pending');

    expect(Transaction::where('user_id', $client->id)->count())->toBe(0)
        ->and(IncomingWebhook::where('user_id', $client->id)->where('status', 'pending')->count())->toBe(1);
});

test('imports a webhook with 1,000 transactions efficiently', function () {
    $client = User::factory()->create();

    $lines = [];
    for ($i = 1; $i <= 1000; $i++) {
        $ref = sprintf('20250615%07d', $i);
        $lines[] = "20250615156,50#{$ref}#note/batch item {$i}/internal_reference/REF{$i}";
    }
    $payload = implode("\n", $lines);

    $start = hrtime(true);
    $response = $this->call(
        'POST',
        "/api/webhooks/paytech/{$client->id}",
        [],
        [],
        [],
        ['CONTENT_TYPE' => 'text/plain'],
        $payload,
    );
    $elapsedMs = (hrtime(true) - $start) / 1_000_000;

    $response->assertOk()
        ->assertJsonPath('status', 'processed')
        ->assertJsonPath('imported_count', 1000);

    expect(Transaction::where('user_id', $client->id)->count())->toBe(1000)
        ->and($elapsedMs)->toBeLessThan(5000);
});
