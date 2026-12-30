<?php

declare(strict_types=1);

namespace App\Wallet\Parsers;

use App\Wallet\Exceptions\InvalidTransactionLineException;

final class AmountParser
{
    public static function toMinorUnits(string $rawAmount): int
    {
        if (! preg_match('/^(\d+),(\d{2})$/', $rawAmount, $matches)) {
            throw new InvalidTransactionLineException("Invalid decimal-comma amount: '{$rawAmount}'.");
        }

        return ((int) $matches[1] * 100) + (int) $matches[2];
    }
//يتأكد إنّو التاريخ YYYYMMDD، وبيفحص بـ checkdate إنّو يوم حقيقي (مثلاً مو 30 شباط)، وبيرجعو بصيغة YYYY-MM-DD.
    public static function parseDate(string $rawDate): string
    {
        if (! preg_match('/^(\d{4})(\d{2})(\d{2})$/', $rawDate, $matches)) {
            throw new InvalidTransactionLineException("Invalid yyyyMMdd date: '{$rawDate}'.");
        }

        $year = (int) $matches[1];
        $month = (int) $matches[2];
        $day = (int) $matches[3];

        if (! checkdate($month, $day, $year)) {
            throw new InvalidTransactionLineException("Calendar date does not exist: '{$rawDate}'.");
        }

        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }
}
