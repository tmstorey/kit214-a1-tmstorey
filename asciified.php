<?php
require __DIR__ . '/vendor/autoload.php';
use GuzzleHttp\Client;

$url = "https://asciified.thelicato.io/api/v2/ascii?text=" . rawurlencode($_GET["text"]) . "&font=" . rawurlencode($_GET["font"]);
$client = new Client();
$response = $client->request('GET', $url);
echo htmlspecialchars($response->getBody());
?>
