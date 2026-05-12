#!/usr/bin/env node
/**
 * Example: Search French companies via the Woxup public API.
 *
 * Usage:
 *   node search-companies.js "Danone"
 *   node search-companies.js "552032534"
 */

const API_BASE = "https://woxup.fr/api/public/companies/search";

async function searchCompanies(query, limit = 10) {
  const url = new URL(API_BASE);
  url.searchParams.set("q", query);
  url.searchParams.set("limit", limit);

  const response = await fetch(url);
  if (!response.ok) {
    throw new Error(`HTTP ${response.status} ${response.statusText}`);
  }
  return await response.json();
}

async function main() {
  const query = process.argv[2];
  if (!query) {
    console.error("Usage: node search-companies.js <query>");
    process.exit(1);
  }

  const data = await searchCompanies(query);
  const companies = data.data || [];
  console.log(`Found ${companies.length} result(s) for '${query}':\n`);

  for (const company of companies) {
    const siren = company.siren || "—";
    const name = company.legal_name || "—";
    const city = company.head_office_city || "";
    console.log(`  ${siren} — ${name}${city ? ` (${city})` : ""}`);
  }
}

main().catch(err => {
  console.error("Error:", err.message);
  process.exit(1);
});
