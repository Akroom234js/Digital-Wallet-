<?php

declare(strict_types=1);

namespace App\Wallet\Exceptions;

use InvalidArgumentException;

final class UnsupportedBankException extends InvalidArgumentException {}
