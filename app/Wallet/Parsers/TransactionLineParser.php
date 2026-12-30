<?php

declare(strict_types=1);

namespace App\Wallet\Parsers;

use App\Wallet\Data\ParsedTransaction;

interface TransactionLineParser
{
    public function parse(string $line): ParsedTransaction;// ما فيه أي كود تنفيذي، بس بيوحّد الشكل مشان باقي النظام يقدر يشتغل مع أي parser من دون ما يهتم بتفاصيل التنفيذ.
}
