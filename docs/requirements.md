# Requirements — Digital Wallet Coding Challenge

Source: `Digital Wallet Coding Challenge .pdf`

## Functional Requirements (FR)

| ID | Requirement | Source |
|----|-------------|--------|
| FR-01 | The application must allow clients to receive money via bank-initiated webhooks. | "When a client receives money, the bank will notify us with a webhook with a body format the bank controls." |
| FR-02 | A single webhook call may contain multiple transaction lines. | "The webhook can contain multiple transactions in a single call." |
| FR-03 | For each webhook, the application must parse each transaction line according to the sending bank's format. | "On each webhook, the app should parse the transaction line..." |
| FR-04 | Parsed transactions must be imported into the database and attached to the target client. | "...and import it into the database, attaching it to the client in the process." |
| FR-05 | Duplicate transactions reported twice or more by the bank must have no effect on the final state of a client's transactions list (idempotency).|
| FR-06 | The application must be able to stop processing webhooks (ingestion) without dropping incoming webhooks.|
| FR-07 | Parse PayTech Bank lines formatted as `Date`, `Amount` (two decimals with decimal comma), `#`, `Reference`, `#`, and slash-separated `key/value` pairs.|
| FR-08 | Parse Acme Bank lines formatted as `Amount` (two decimals with decimal comma), `//`, `Reference`, `//`, `Date`.|
| FR-09 | Generate a standard UTF-8 XML `PaymentRequestMessage` for outgoing transfers containing `TransferInfo` (`Reference`, `Date`, `Amount`, `Currency`), `SenderInfo` (`AccountNumber`), and `ReceiverInfo` (`BankCode`, `AccountNumber`, `BeneficiaryName`).|
| FR-10 | Omit the `<Notes>` tag when there are no notes.|
| FR-11 | Include the `<PaymentType>` tag only when its value is other than `99`.|
| FR-12 | Include the `<ChargeDetails>` tag only when its value is other than `SHA`.|

## Non-Functional Requirements (NFR)

| ID | Requirement | Source |
|----|-------------|--------|
| NFR-01 | The bank controls its webhook body format; the application must never require changing the bank's format. | "a webhook with a body format the bank controls" |
| NFR-02 | Sending-money scope is strictly XML generation; bank communication and persisting transfers are out of scope. | "For this, you need to only worry about generating the XML. Communication with the bank or tracking the transfer in the database are out of scope for this part of the challenge." |
| NFR-03 | Repository history should keep framework initialization files separate from challenge implementation commits. | "Please include a commit with the framework's init files, and then organize your work in commits as you see fit..." |
| NFR-04 | Code must follow clean, consistent styling with no commented-out code or debug calls (`dd()`, `dump()`). | "Submitted code must look clean with standard styling applied. This includes consistent indentation, no commented-out code or debug calls like dd() or dump()." |
| NFR-05 | Solution must be covered with automated tests (Pest), including sample lines, XML rules, and a 1,000-transaction webhook import. | "Ensure your solution is covered with automated tests." |
| NFR-06 | Webhook parsing and import must handle 1,000 transactions in a single call with acceptable performance and efficiency. | "Take efficiency and scaling into consideration. An example would be to create a test case that parses a webhook with 1,000 transactions inside of it with acceptable performance." |
| NFR-07 | Documentation (design decisions, assumptions, traceability) should be maintained. | "Adding documentation in the README file is heavily encouraged." |

## 3 Questions for the Business

1. **Client identification:** How does each bank webhook identify which client receives the money (e.g., a client ID/IBAN in the URL, a request header, or a field inside the body)?
2. **Idempotency key & currency:** Is a transaction reference unique globally, per bank (`bank + reference`), or per client? And which default currency should be stored for incoming transactions since neither PayTech nor Acme sample lines include a currency code?
3. **Ingestion pause & replay semantics:** When ingestion is paused and later resumed, should stored pending webhooks be replayed automatically in FIFO order via a queue worker/command, and should the webhook endpoint return `202 Accepted` while paused?
