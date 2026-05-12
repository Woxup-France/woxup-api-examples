<?php
/**
 * Example: Search French companies via the Woxup public API.
 *
 * Usage:
 *   php search-companies.php "Danone"
 *   php search-companies.php "552032534"
 */

const API_BASE = "https://woxup.fr/api/public/companies/search";


function search_companies(string $query, int $limit = 10): array {
    $url = API_BASE . "?" . http_build_query([
        "q" => $query,
        "limit" => $limit,
    ]);

    $context = stream_context_create([
        "http" => ["timeout" => 10],
    ]);

    $json = file_get_contents($url, false, $context);
    if ($json === false) {
        throw new RuntimeException("Failed to fetch API");
    }

    return json_decode($json, true) ?? [];
}


// Main
if ($argc < 2) {
    fwrite(STDERR, "Usage: php search-companies.php <query>\n");
    exit(1);
}

$query = $argv[1];
$data = search_companies($query);
$companies = $data["data"] ?? [];

echo sprintf("Found %d result(s) for '%s':\n\n", count($companies), $query);

foreach ($companies as $company) {
    $siren = $company["siren"] ?? "—";
    $name = $company["legal_name"] ?? "—";
    $city = $company["head_office_city"] ?? "";
    $cityStr = $city ? " ({$city})" : "";
    echo "  {$siren} — {$name}{$cityStr}\n";
}
