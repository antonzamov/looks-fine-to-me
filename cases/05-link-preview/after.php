<?php

require __DIR__ . '/../../lab/shop.php';

/** Loads one address without following redirects. */
function load(string $url): CurlHandle
{
    $parts = parse_url($url);
    $scheme = $parts['scheme'] ?? '';
    $host = $parts['host'] ?? '';
    $port = $parts['port'] ?? ($scheme === 'https' ? 443 : 80);
    $ip = ip_of($host);

    if (!in_array($scheme, ['http', 'https'], true)
        || !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_GLOBAL_RANGE)
    ) {
        refuse(422, 'This address is not allowed');
    }

    $request = curl_init($url);
    curl_setopt_array($request, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5,
        // Connect to the address we have checked. A second look-up could give
        // curl a different one.
        CURLOPT_RESOLVE => ["$host:$port:$ip"],
    ]);

    return $request;
}

$url = $_POST['url'];

// A harmless address can redirect to a forbidden one, so every step is checked.
for ($i = 0; $i < 4; $i++) {
    $request = load($url);
    $html = (string) curl_exec($request);
    $next = curl_getinfo($request, CURLINFO_REDIRECT_URL);
    if (!$next) {
        break;
    }
    $url = $next;
}

preg_match('#<title>(.*?)</title>#is', $html, $title);
answer(['title' => $title[1] ?? $url]);
