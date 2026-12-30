<?php

use App\Wallet\Data\PaymentRequest;
use App\Wallet\Xml\PaymentRequestXmlBuilder;

function makePaymentRequest(
    array $notes = ['Lorem Epsum', 'Dolor Sit Amet'],
    int|string $paymentType = 421,
    string $chargeDetails = 'RB',
): PaymentRequest {
    return new PaymentRequest(
        reference: 'e0f4763d-28ea-42d4-ac1c-c4013c242105',
        date: '2025-02-25 06:33:00+03',
        amount: '177.39',
        currency: 'SAR',
        senderAccountNumber: 'SA6980000204608016212908',
        receiverBankCode: 'FDCSSARI',
        receiverAccountNumber: 'SA6980000204608016211111',
        receiverBeneficiaryName: 'Jane Doe',
        notes: $notes,
        paymentType: $paymentType,
        chargeDetails: $chargeDetails,
    );
}

test('builds complete PaymentRequestMessage XML with all optional tags', function () {
    $xml = (new PaymentRequestXmlBuilder)->build(makePaymentRequest());
    $doc = new SimpleXMLElement($xml);

    expect($xml)->toContain('<?xml version="1.0" encoding="utf-8"?>')
        ->and((string) $doc->TransferInfo->Reference)->toBe('e0f4763d-28ea-42d4-ac1c-c4013c242105')
        ->and((string) $doc->TransferInfo->Date)->toBe('2025-02-25 06:33:00+03')
        ->and((string) $doc->TransferInfo->Amount)->toBe('177.39')
        ->and((string) $doc->TransferInfo->Currency)->toBe('SAR')
        ->and((string) $doc->SenderInfo->AccountNumber)->toBe('SA6980000204608016212908')
        ->and((string) $doc->ReceiverInfo->BankCode)->toBe('FDCSSARI')
        ->and((string) $doc->ReceiverInfo->AccountNumber)->toBe('SA6980000204608016211111')
        ->and((string) $doc->ReceiverInfo->BeneficiaryName)->toBe('Jane Doe')
        ->and((string) $doc->Notes->Note[0])->toBe('Lorem Epsum')
        ->and((string) $doc->Notes->Note[1])->toBe('Dolor Sit Amet')
        ->and((string) $doc->PaymentType)->toBe('421')
        ->and((string) $doc->ChargeDetails)->toBe('RB');
});

test('omits Notes tag when there are no notes', function () {
    $xml = (new PaymentRequestXmlBuilder)->build(makePaymentRequest(notes: []));
    $doc = new SimpleXMLElement($xml);

    expect($xml)->not->toContain('<Notes')
        ->and(isset($doc->Notes))->toBeFalse();
});

test('omits PaymentType tag when value is 99', function () {
    $xml = (new PaymentRequestXmlBuilder)->build(makePaymentRequest(paymentType: 99));
    $doc = new SimpleXMLElement($xml);

    expect($xml)->not->toContain('<PaymentType')
        ->and(isset($doc->PaymentType))->toBeFalse();
});

test('omits ChargeDetails tag when value is SHA', function () {
    $xml = (new PaymentRequestXmlBuilder)->build(makePaymentRequest(chargeDetails: 'SHA'));
    $doc = new SimpleXMLElement($xml);

    expect($xml)->not->toContain('<ChargeDetails')
        ->and(isset($doc->ChargeDetails))->toBeFalse();
});
