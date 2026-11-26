import request from "supertest";
import { describe, it, expect, afterAll } from "vitest";
import app from "../../src/app.js";
import pool from "../../src/config/db.js";

describe("GET /health", () => {
  afterAll(async () => {
    await pool.end();
  });

  it("connects to PostgreSQL and returns 200 ok", async () => {
    const res = await request(app).get("/health");
    expect(res.status).toBe(200);
    expect(res.body).toEqual({
      status: "ok",
      database: "connected",
    });
  });
});
