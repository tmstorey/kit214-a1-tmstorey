<?php
/**
 * Asciified API proxy page.
 *
 * Due to CORS restrictions, we need to proxy the GET requests through PHP.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

require __DIR__ . '/vendor/autoload.php';
use GuzzleHttp\Client;

$url = "https://asciified.thelicato.io/api/v2/ascii?text=" . rawurlencode($_GET["text"]) . "&font=" . rawurlencode($_GET["font"]);
$client = new Client();
$response = $client->request('GET', $url);
echo htmlspecialchars($response->getBody());
?>
