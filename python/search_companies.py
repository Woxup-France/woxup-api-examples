#!/usr/bin/env python3
"""
Example: Search French companies via the Woxup public API.

Usage:
    python search_companies.py "Danone"
    python search_companies.py "552032534"
"""
import sys
import json
import urllib.parse
import urllib.request


API_BASE = "https://woxup.fr/api/public/companies/search"


def search_companies(query: str, limit: int = 10) -> dict:
    """Search Woxup for companies matching a query."""
    params = urllib.parse.urlencode({"q": query, "limit": limit})
    url = f"{API_BASE}?{params}"
    with urllib.request.urlopen(url, timeout=10) as response:
        return json.loads(response.read().decode())


def main():
    if len(sys.argv) < 2:
        print("Usage: python search_companies.py <query>")
        sys.exit(1)

    query = sys.argv[1]
    data = search_companies(query)

    companies = data.get("data", [])
    print(f"Found {len(companies)} result(s) for '{query}':\n")

    for company in companies:
        siren = company.get("siren", "—")
        name = company.get("legal_name", "—")
        city = company.get("head_office_city", "")
        print(f"  {siren} — {name}{f' ({city})' if city else ''}")


if __name__ == "__main__":
    main()
