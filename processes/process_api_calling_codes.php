<?php
$cacheFile = __DIR__ . '/countries_cache.json';
$cacheTtl  = 30 * 24 * 60 * 60; // 30 days

if (file_exists($cacheFile) && (time() - filemtime($cacheFile)) < $cacheTtl) {
    $allCountries = json_decode(file_get_contents($cacheFile), true) ?? [];
} else {
    // Tip: Test with 'rc_live_demo' first if you want to verify the connection immediately
    $apiKey = getenv('RESTCOUNTRIES_API_KEY') ?: 'rc_live_7de2e481afb2469fb2e9ccef3cbc9e97';
    $limit  = 100;
    $offset = 0;
    $allCountries = [];

    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_HTTPHEADER     => [
            'Authorization: Bearer ' . trim($apiKey),
            'Accept: application/json',
        ],
        CURLOPT_USERAGENT      => 'Casa-Feraido-App/1.0',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false, // Prevents silent redirects to the HTML homepage
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT        => 10,
    ]);

    do {
        $query = http_build_query([
            'response_fields' => 'names.common,calling_codes',
            'limit'           => $limit,
            'offset'          => $offset,
        ]);

        // Must include the "api." subdomain
        $url = 'https://api.restcountries.com/countries/v5?' . $query;
        curl_setopt($ch, CURLOPT_URL, $url);

        $response = curl_exec($ch);
        if ($response === false) {
            throw new RuntimeException('cURL Error: ' . curl_error($ch));
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $data = json_decode($response, true);

        if ($httpCode >= 400 || json_last_error() !== JSON_ERROR_NONE) {
            $jsonErr = json_last_error_msg();
            $preview = htmlspecialchars(substr($response, 0, 300));
            throw new RuntimeException("API Error ({$httpCode}) [{$jsonErr}] on {$url}: {$preview}");
        }

        $batch = $data['data']['objects'] ?? [];
        $allCountries = array_merge($allCountries, $batch);

        $offset += $limit;
    } while (count($batch) === $limit);

    curl_close($ch);

    usort($allCountries, fn($a, $b) => strcmp($a['names']['common'] ?? '', $b['names']['common'] ?? ''));

    if (!empty($allCountries)) {
        file_put_contents($cacheFile, json_encode($allCountries), LOCK_EX);
    }
}

// Display country names and calling codes
$uniqueCodes = [];

foreach ($allCountries as $country) {
    foreach ($country['calling_codes'] ?? [] as $code) {
        $code = trim((string) $code);
        if ($code !== '') {
            $unique_codes[$code] = '+' . $code;
        }
    }
}
foreach ($allCountries as $country){
    foreach ($country['names["common"]'] ?? [] as $name){
        if ($name !== ''){
            $unique_name[$name] = $name;
        }
    }
}

// Sort numerically (1, 7, 20, 44...)
ksort($uniqueCodes, SORT_NUMERIC);

foreach ($uniqueCodes as $formattedCode) {
    echo htmlspecialchars($formattedCode) . '<br>';
}


?>

<?php /* api code/key rc_live_7de2e481afb2469fb2e9ccef3cbc9e97*/?>