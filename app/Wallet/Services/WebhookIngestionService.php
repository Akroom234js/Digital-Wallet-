<?php

declare(strict_types=1);

namespace App\Wallet\Services;

use App\Models\IncomingWebhook;
use App\Models\Transaction;
use App\Models\User;
use App\Wallet\Exceptions\InvalidTransactionLineException;
use App\Wallet\Parsers\ParserRegistry;
use Illuminate\Support\Facades\DB;
use Throwable;

final class WebhookIngestionService
{
    public function __construct(private readonly ParserRegistry $parserRegistry) {}

    /**
     * @return array{webhook: IncomingWebhook, status: string, imported_count: int}
     */
    public function ingest(string $bank, User $client, string $payload): array
    {
        $normalizedBank = strtolower($bank);

        // Always persist raw webhook first so pausing ingestion never drops incoming data.
        $webhook = IncomingWebhook::create([
            'bank' => $normalizedBank,
            'user_id' => $client->id,
            'payload' => $payload,
            'status' => 'pending',
        ]);

        if (! config('wallet.ingestion_enabled', true)) {//بحال الاستقبال ممنوع 
            return [
                'webhook' => $webhook,
                'status' => 'pending',
                'imported_count' => 0,
            ];
        }

        $importedCount = $this->processWebhook($webhook);

        return [
            'webhook' => $webhook->fresh(),//بيرجع القيمة بعد التحديث
            'status' => 'processed',
            'imported_count' => $importedCount,
        ];
    }

    public function processWebhook(IncomingWebhook $webhook): int
    {
        $parser = $this->parserRegistry->resolve($webhook->bank);
        $lines = preg_split('/\r\n|\r|\n/', $webhook->payload) ?: [];
        $now = now();
        $currency = (string) config('wallet.default_currency', 'SAR');
        $chunkSize = max(1, (int) config('wallet.import_chunk_size', 500));

        try {
            $rows = [];
            foreach ($lines as $line) {
                $trimmed = trim($line);
                if ($trimmed === '') {
                    continue;
                }

                $tx = $parser->parse($trimmed);
                $rows[] = [
                    'user_id' => $webhook->user_id,
                    'incoming_webhook_id' => $webhook->id,
                    'bank' => $webhook->bank,
                    'reference' => $tx->reference,
                    'amount_minor' => $tx->amountMinor,
                    'currency' => $currency,
                    'transaction_date' => $tx->date,
                    'metadata' => json_encode($tx->metadata, JSON_THROW_ON_ERROR),
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            $inserted = 0;
            DB::transaction(function () use ($rows, $chunkSize, $webhook, $now, &$inserted): void {
                foreach (array_chunk($rows, $chunkSize) as $chunk) {
                    $inserted += Transaction::query()->insertOrIgnore($chunk); //insertOrIgnore: بتضيف البيانات بس لو مافي شي بنفس الـ unique key بتعمل skip
                }

                $webhook->update([
                    'status' => 'processed',
                    'error' => null,
                    'processed_at' => $now,
                ]);
            });

            return $inserted;
        } catch (InvalidTransactionLineException|Throwable $e) {
            $webhook->update([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}
