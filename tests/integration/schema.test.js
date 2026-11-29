import { describe, it, expect, afterAll } from "vitest";
import pool from "../../src/config/db.js";

describe("Database schema", () => {
  afterAll(async () => {
    await pool.end();
  });

  it("has all four core tables created", async () => {
    const { rows } = await pool.query(`
      SELECT table_name
      FROM information_schema.tables
      WHERE table_schema = 'public'
        AND table_name IN ('clients', 'webhook_events', 'transactions', 'system_settings')
      ORDER BY table_name
    `);

    expect(rows.map((r) => r.table_name)).toEqual([
      "clients",
      "system_settings",
      "transactions",
      "webhook_events",
    ]);
  });

  it("initializes ingestion_paused to false", async () => {
    const { rows } = await pool.query(
      "SELECT value FROM system_settings WHERE key = 'ingestion_paused'",
    );
    expect(rows[0]?.value).toBe("false");
  });

  it("enforces unique (bank_name, reference) on transactions", async () => {
    const client = await pool.connect();
    try {
      await client.query("BEGIN");

      const { rows: clientRows } = await client.query(
        "INSERT INTO clients (name, account_number) VALUES ($1, $2) RETURNING id",
        ["Test Client", "SA0000000000000000000001"],
      );
      const clientId = clientRows[0].id;

      await client.query(
        `INSERT INTO transactions (client_id, bank_name, reference, amount_minor, transaction_date)
         VALUES ($1, 'paytech', 'REF-TEST-1', 15650, '2025-06-15')`,
        [clientId],
      );

      const dupResult = await client.query(
        `INSERT INTO transactions (client_id, bank_name, reference, amount_minor, transaction_date)
         VALUES ($1, 'paytech', 'REF-TEST-1', 15650, '2025-06-15')
         ON CONFLICT (bank_name, reference) DO NOTHING`,
        [clientId],
      );

      expect(dupResult.rowCount).toBe(0);
      await client.query("ROLLBACK");
    } finally {
      client.release();
    }
  });
});
