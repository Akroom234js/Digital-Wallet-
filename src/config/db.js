import "dotenv/config";
import pg from "pg";

const { Pool } = pg;

const connectionString = process.env.DATABASE_URL || "";
const useSsl =
  connectionString.includes("sslmode=require") ||
  connectionString.includes("neon.tech");

const pool = new Pool({
  connectionString,
  ssl: useSsl ? { rejectUnauthorized: false } : false,
  // Neon free tier takes a couple seconds to wake up after idle
  connectionTimeoutMillis: 10000,
});

export default pool;
