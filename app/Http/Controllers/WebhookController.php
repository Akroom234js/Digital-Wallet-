<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use App\Wallet\Exceptions\InvalidTransactionLineException;
use App\Wallet\Exceptions\UnsupportedBankException;
use App\Wallet\Services\WebhookIngestionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class WebhookController extends Controller
{
    public function __invoke(
        Request $request,
        string $bank,
        User $client,
        WebhookIngestionService $service,
    ): JsonResponse {
        try {
            $result = $service->ingest($bank, $client, $request->getContent());
        } catch (UnsupportedBankException $e) {
            return response()->json(['error' => $e->getMessage()], 404);
        } catch (InvalidTransactionLineException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }

        $httpStatus = $result['status'] === 'pending' ? 202 : 200;

        return response()->json([
            'webhook_id' => $result['webhook']->id,
            'status' => $result['status'],
            'imported_count' => $result['imported_count'],
        ], $httpStatus);
    }
}
