# Assumptions — Digital Wallet Coding Challenge

Each assumption is labeled `GIVEN` (explicitly stated in the brief) or `ASSUMED` (inferred to make the design complete and testable).

| ID | Status | Assumption | Rationale / Impact |
|----|--------|------------|--------------------|
| A-01 | `GIVEN` | The bank controls the webhook body format; we never alter or reformat bank input specs. | Parsers adapt strictly to PayTech and Acme formats as provided. |
| A-02 | `GIVEN` | PayTech sample format is `yyyyMMdd` + `amount` (decimal comma, 2 decimals) + `#` + `reference` + `#` + `key/value/...`. | Exact sample: `20250615156,50#202506159000001#note/debt payment march/internal_reference/A462JE81`. |
| A-03 | `GIVEN` | Acme sample format is `amount` (decimal comma, 2 decimals) + `//` + `reference` + `//` + `yyyyMMdd`. | Exact sample: `156,50//202506159000001//20250615`. |
| A-04 | `GIVEN` | Sending money only requires generating the XML string; no HTTP call to banks and no DB table for outgoing transfers. | Explicitly out of scope in the brief. |
| A-05 | `GIVEN` | `<Notes>` is omitted when empty; `<PaymentType>` is omitted when equal to `99`; `<ChargeDetails>` is omitted when equal to `SHA`. | Explicitly required by the brief's XML notes. |
| A-06 | `GIVEN` | Duplicate transactions reported twice or more must have no effect on the client's final transactions list. | Enforced at the database level via unique constraint. |
| A-07 | `GIVEN` | Ingestion can be paused without dropping incoming webhooks. | Raw webhooks are always persisted to `incoming_webhooks` before checking the ingestion flag. |
| A-08 | `ASSUMED` | Amounts are stored as integer minor units (e.g., `156,50` → `15650`) to eliminate floating-point rounding errors. | Standard financial software practice; avoids `float` precision bugs. |
| A-09 | `ASSUMED` | The idempotency key is the composite `(bank, reference)` pair. | Prevents collisions between different banks that happen to use the same reference string (as seen in the brief's two samples). |
| A-10 | `ASSUMED` | Target client is identified by the route parameter `POST /api/webhooks/{bank}/{client}` where `{client}` is the `users.id`. | Neither bank sample payload includes a client identifier or IBAN. |
| A-11 | `ASSUMED` | Default currency for imported incoming transactions is `SAR`, matching the outgoing XML sample. | Neither PayTech nor Acme sample lines specify currency. |
| A-12 | `ASSUMED` | Ingestion pause is controlled via `config('wallet.ingestion_enabled')` (`WALLET_INGESTION_ENABLED`). | Simple, deterministic toggle for both runtime operations and automated tests. |
| A-13 | `ASSUMED` | Multiple lines in a webhook body are separated by `\n` or `\r\n`, and blank trailing lines are ignored. | Standard plain-text webhook batching behavior. |
| A-14 | `ASSUMED` | In PayTech key-value pairs, keys and values alternate around `/` and trailing empty segments are ignored. | Matches `note/debt payment march/internal_reference/A462JE81`. |
| A-15 | `ASSUMED` | The XML `<Note>` elements ignore empty/whitespace-only entries when deciding whether `<Notes>` should be rendered. | Avoids emitting an empty `<Notes/>` container. |
