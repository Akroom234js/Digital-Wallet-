<?php

declare(strict_types=1);

namespace App\Wallet;

enum BankCode: string
{
    case PayTech = 'paytech';
    case Acme = 'acme';
}
