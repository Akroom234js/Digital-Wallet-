# Traceability Matrix — Digital Wallet Coding Challenge

Links each requirement in `docs/requirements.md` to its automated Pest test and latest verified status.

| Requirement | Description | Test File :: Test Case | Status |
|-------------|-------------|------------------------|--------|
| FR-01 | Receive money via bank-initiated webhook | `tests/Feature/WebhookIngestionTest.php :: imports PayTech webhook transactions and attaches them to the client` | BLOCKED (DB offline: Sail/MySQL not running) |
| FR-02 | Multiple transactions in a single webhook call | `tests/Feature/WebhookIngestionTest.php :: imports PayTech webhook transactions and attaches them to the client` | BLOCKED (DB offline: Sail/MySQL not running) |
| FR-03 | Parse transaction line per bank format | `tests/Unit/PayTechParserTest.php`, `tests/Unit/AcmeParserTest.php` | PASS |
| FR-04 | Import parsed transactions attached to client | `tests/Feature/WebhookIngestionTest.php :: imports PayTech webhook transactions and attaches them to the client` | BLOCKED (DB offline: Sail/MySQL not running) |
| FR-05 | Duplicate transactions have no effect (idempotency) | `tests/Feature/WebhookIngestionTest.php :: duplicate transactions reported twice have no effect on client list` | BLOCKED (DB offline: Sail/MySQL not running) |
| FR-06 | Pause ingestion without dropping incoming webhooks | `tests/Feature/WebhookIngestionTest.php :: stores incoming webhook without dropping it when ingestion is paused` | BLOCKED (DB offline: Sail/MySQL not running) |
| FR-07 | PayTech exact sample line (decimal comma, `yyyyMMdd`, key/value pairs) | `tests/Unit/PayTechParserTest.php :: parses exact PayTech sample line with decimal comma, yyyyMMdd date, and key-value pairs` | PASS |
| FR-07 (err) | Reject malformed PayTech line | `tests/Unit/PayTechParserTest.php :: rejects malformed PayTech transaction line` | PASS |
| FR-08 | Acme exact sample line (decimal comma, `yyyyMMdd`) | `tests/Unit/AcmeParserTest.php :: parses exact Acme sample line with decimal comma and yyyyMMdd date` | PASS |
| FR-08 (err) | Reject malformed Acme line | `tests/Unit/AcmeParserTest.php :: rejects malformed Acme transaction line` | PASS |
| FR-09 | Generate standard UTF-8 `PaymentRequestMessage` XML | `tests/Unit/PaymentRequestXmlBuilderTest.php :: builds complete PaymentRequestMessage XML with all optional tags` | PASS |
| FR-10 | Omit `<Notes>` tag when empty | `tests/Unit/PaymentRequestXmlBuilderTest.php :: omits Notes tag when there are no notes` | PASS |
| FR-11 | Omit `<PaymentType>` tag when value is `99` | `tests/Unit/PaymentRequestXmlBuilderTest.php :: omits PaymentType tag when value is 99` | PASS |
| FR-12 | Omit `<ChargeDetails>` tag when value is `SHA` | `tests/Unit/PaymentRequestXmlBuilderTest.php :: omits ChargeDetails tag when value is SHA` | PASS |
| NFR-01 | Never change bank format | Enforced by `PayTechParser` & `AcmeParser` (documented in `docs/assumptions.md`) | PASS |
| NFR-04 | Clean styling (`vendor/bin/pint`), no `dd()`/`dump()` | `vendor\bin\pint` | PASS |
| NFR-06 | Import 1,000 transactions in one webhook with acceptable performance | `tests/Feature/WebhookIngestionTest.php :: imports a webhook with 1,000 transactions efficiently` | BLOCKED (DB offline: Sail/MySQL not running) |

## Verification Environment Note

- `tests/Unit`: **9 passed (30 assertions)** in `1.29s`.
- `tests/Feature`: `ExampleTest` passed (**1/1**). The 4 DB-backed tests in `WebhookIngestionTest` require a running MySQL database (e.g., `./vendor/bin/sail up -d` or local `pdo_sqlite` enabled in PHP).
- Git push: **Not executed** (per user instruction).
