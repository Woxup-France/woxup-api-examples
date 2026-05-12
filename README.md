# Woxup API — Code Examples 🇫🇷

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![API](https://img.shields.io/badge/API-Free-green.svg)](https://woxup.fr/api/public/companies/search)

> Code examples showing how to use the free public [Woxup API](https://woxup.fr/api/public/companies/search) to access French open business data: 16M+ companies (SIRENE), trademarks (INPI), condominiums (RNIC), and real estate transactions (DVF).

Maintained by [Woxup](https://woxup.fr) — a French B2B directory built entirely on official open data.

## Table of Contents

- [Why Woxup API?](#why-woxup-api)
- [Quick start](#quick-start)
- [Available endpoints](#available-endpoints)
- [Examples](#examples)
  - [cURL](#curl)
  - [Python](#python)
  - [Node.js](#nodejs)
  - [PHP](#php)
- [Rate limiting & terms](#rate-limiting--terms)
- [License](#license)

---

## Why Woxup API?

The Woxup public API provides **free access** to enriched French open data:

- 🏢 **16+ million companies** cross-referenced from SIRENE, RNE, BODACC, RNIC
- 🛡️ **3.3M trademarks** with linked owners (INPI)
- 🏠 **635k condominiums** with property managers (RNIC ANHA)
- 💰 **20M+ real estate transactions** 2021-2025 (DVF DGFiP)
- 👥 **Directors network** with cross-mandate visualization

All data is sourced from official French government datasets under the [Etalab 2.0 license](https://www.etalab.gouv.fr/licence-ouverte-open-licence).

**No API key required for the public endpoint.**

## Quick start

```bash
curl "https://woxup.fr/api/public/companies/search?q=Danone"
```

You get a JSON response with matching companies. That's it.

## Available endpoints

| Endpoint | Description |
|---|---|
| `GET /api/public/companies/search?q={query}` | Search companies by name, SIREN, SIRET, city |
| `GET /api/v3/marques/{numero}` | Get trademark details by INPI number |
| `GET /api/v3/marques/search?q={query}` | Search trademarks |
| `GET /api/public/marques/suggest?q={query}` | Trademark autocomplete |

For full documentation, see [woxup.fr/aide](https://woxup.fr/aide).

## Examples

### cURL

Search companies named "Danone":

```bash
curl -sS "https://woxup.fr/api/public/companies/search?q=Danone" | jq
```

Search by SIREN:

```bash
curl -sS "https://woxup.fr/api/public/companies/search?q=552032534" | jq
```

Search trademarks:

```bash
curl -sS "https://woxup.fr/api/v3/marques/search?q=L'OREAL" | jq
```

### Python

See [`python/search_companies.py`](python/search_companies.py)

```python
import requests

def search_companies(query: str, limit: int = 10):
    url = "https://woxup.fr/api/public/companies/search"
    response = requests.get(url, params={"q": query, "limit": limit})
    response.raise_for_status()
    return response.json()

# Usage
results = search_companies("Danone")
for company in results.get("data", []):
    print(f"{company['siren']} — {company['legal_name']}")
```

### Node.js

See [`nodejs/search-companies.js`](nodejs/search-companies.js)

```javascript
async function searchCompanies(query, limit = 10) {
  const url = new URL("https://woxup.fr/api/public/companies/search");
  url.searchParams.set("q", query);
  url.searchParams.set("limit", limit);
  
  const response = await fetch(url);
  if (!response.ok) throw new Error(`HTTP ${response.status}`);
  return await response.json();
}

// Usage
const results = await searchCompanies("Danone");
for (const company of results.data || []) {
  console.log(`${company.siren} — ${company.legal_name}`);
}
```

### PHP

See [`php/search-companies.php`](php/search-companies.php)

```php
<?php
function searchCompanies(string $query, int $limit = 10): array {
    $url = "https://woxup.fr/api/public/companies/search?" . http_build_query([
        "q" => $query,
        "limit" => $limit,
    ]);
    $json = file_get_contents($url);
    return json_decode($json, true);
}

$results = searchCompanies("Danone");
foreach ($results["data"] ?? [] as $company) {
    echo "{$company['siren']} — {$company['legal_name']}\n";
}
```

## Rate limiting & terms

- **Rate limit** : reasonable use (no formal quota for low-volume usage)
- **No commercial scraping** : if you need bulk data, use [data.gouv.fr SIRENE](https://www.data.gouv.fr/fr/datasets/base-sirene-des-entreprises-et-de-leurs-etablissements-siren-siret/) directly
- **Attribution** : mention Woxup as source when you display data from this API
- **GDPR compliance** : the API respects INSEE diffusion opt-outs (`diffusion_status='N'` are excluded)

For high-volume API access or commercial use, contact [contact@woxup.fr](mailto:contact@woxup.fr).

## Contributing

Contributions welcome! Please:

1. Fork this repo
2. Add your example in the appropriate language folder
3. Update this README with a link
4. Submit a PR

## License

[MIT](LICENSE) — feel free to use these examples in your own projects.

---

Maintained by [Woxup](https://woxup.fr) · Contact: [contact@woxup.fr](mailto:contact@woxup.fr) · [Awesome French Open Data](https://github.com/Woxup-France/awesome-french-open-data)
