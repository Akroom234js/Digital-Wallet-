<?php

declare(strict_types=1);// للالتزام الصارم بانواع البيانات

namespace App\Wallet\Data;

final readonly class PaymentRequest
{
    /** تعليق توضيحي في نسخ بي اش بي الجديدة لتوضيح محتويات مصفوفة الملاحظة
     * @param  array<int, string>  $notes
     */
    public function __construct(
        public string $reference,
        public string $date,
        public string $amount,
        public string $currency,
        public string $senderAccountNumber,
        public string $receiverBankCode,
        public string $receiverAccountNumber,
        public string $receiverBeneficiaryName,
        public array $notes = [],
        public int|string $paymentType = 99,
        public string $chargeDetails = 'SHA',
    ) {}
}
