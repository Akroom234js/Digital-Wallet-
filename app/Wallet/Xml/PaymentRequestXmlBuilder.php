<?php

declare(strict_types=1);

namespace App\Wallet\Xml;

use App\Wallet\Data\PaymentRequest;
use DOMDocument;
use DOMElement;

final class PaymentRequestXmlBuilder
{
    public function build(PaymentRequest $request): string
    {
        $dom = new DOMDocument('1.0', 'utf-8');
        $dom->formatOutput = true;

        $root = $dom->createElement('PaymentRequestMessage');
        $dom->appendChild($root);

        $transferInfo = $dom->createElement('TransferInfo');
        $this->appendText($dom, $transferInfo, 'Reference', $request->reference);
        $this->appendText($dom, $transferInfo, 'Date', $request->date);
        $this->appendText($dom, $transferInfo, 'Amount', $request->amount);
        $this->appendText($dom, $transferInfo, 'Currency', $request->currency);
        $root->appendChild($transferInfo);

        $senderInfo = $dom->createElement('SenderInfo');
        $this->appendText($dom, $senderInfo, 'AccountNumber', $request->senderAccountNumber);
        $root->appendChild($senderInfo);

        $receiverInfo = $dom->createElement('ReceiverInfo');
        $this->appendText($dom, $receiverInfo, 'BankCode', $request->receiverBankCode);
        $this->appendText($dom, $receiverInfo, 'AccountNumber', $request->receiverAccountNumber);
        $this->appendText($dom, $receiverInfo, 'BeneficiaryName', $request->receiverBeneficiaryName);
        $root->appendChild($receiverInfo);

        $this->appendNotesIfPresent($dom, $root, $request->notes);

        if ((string) $request->paymentType !== '99') {
            $this->appendText($dom, $root, 'PaymentType', (string) $request->paymentType);
        }

        if ($request->chargeDetails !== 'SHA') {
            $this->appendText($dom, $root, 'ChargeDetails', $request->chargeDetails);
        }

        return (string) $dom->saveXML();
    }

    /**
     * @param  array<int, string>  $notes
     */
    private function appendNotesIfPresent(DOMDocument $dom, DOMElement $parent, array $notes): void
    {
        $filtered = array_values(array_filter(
            $notes,
            static fn (string $note): bool => trim($note) !== '',
        ));

        if ($filtered === []) {
            return;
        }

        $notesElement = $dom->createElement('Notes');
        foreach ($filtered as $note) {
            $this->appendText($dom, $notesElement, 'Note', $note);
        }

        $parent->appendChild($notesElement);
    }

    private function appendText(DOMDocument $dom, DOMElement $parent, string $tag, string $value): void
    {
        $element = $dom->createElement($tag);
        $element->appendChild($dom->createTextNode($value));
        $parent->appendChild($element);
    }
}
