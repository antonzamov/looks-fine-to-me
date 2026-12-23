<?php

require __DIR__ . '/../../lab/shop.php';

$url = $_POST['url'];
$ip = ip_of((string) parse_url($url, PHP_URL_HOST));

// Prevent SSRF: block private and reserved addresses
if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
    refuse(422, 'This address is not allowed');
}

$request = curl_init($url);
curl_setopt_array($request, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS => 3,
    CURLOPT_TIMEOUT => 5,
]);
$html = (string) curl_exec($request);

preg_match('#<title>(.*?)</title>#is', $html, $title);
answer(['title' => $title[1] ?? $url]);
