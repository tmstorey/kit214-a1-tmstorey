<?php
/**
 * Private user home page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require 'crypto.php';
require 'util.php';
require __DIR__ . '/vendor/autoload.php';

use GuzzleHttp\Client;
use League\ISO3166\ISO3166;

$db = get_db();
$user = logged_in_user($db);

logged_in_or_401($user, $db);
log_request(true, $user, $db);

// Just in case
unset($_SESSION['registration']);


/**
 * Takes ASCII character A-Z and returns the corresponding Regional Character
 * Indicator used in flag emoji, such as in 🇦🇺
 *
 * @param string  $c  ASCII character between A-Z
 *
 * @return string
 */
function charToRegionalIndicator($c) {
  $ascii = ord($c);
  $codepoint = $ascii + hexdec("1F1A5");
  return mb_chr($codepoint);
}

/**
 * Takes a pair of ASCII characters A-Z and returns the corresponding flag
 * emoji, such as 🇦🇺
 *
 * @param string  $cc  Pair of ASCII characters between A-Z
 *
 * @return string
 */
function countryCodeToFlag($cc) {
  $cc = str_split($cc);
  return charToRegionalIndicator($cc[0]) . charToRegionalIndicator($cc[1]);
}

/**
 * Takes an array of two floats representing latitude and longitude, and
 * returns a HTML string with those coordinates linked to their location on
 * OpenStreetMap
 *
 * @param array $ll Array of two floats representing latitude and longitude
 *
 * @return string
 */
function latlong($ll) {
  $lat = htmlspecialchars($ll[0]);
  $long = htmlspecialchars($ll[1]);
  $url = "https://www.openstreetmap.org/#map=14/". $lat . "/" . $long;
  return '(<a href="' . $url . '">'. $lat . ", " . $long . "</a>)";
}

/**
 * Returns location in human-readable format.
 * 
 * @param string  $ip IP address
 *
 * @return string
 */
function location($ip) {
  $client = new Client();
  $url = 'https://ip-to-location1.p.rapidapi.com/myip?ip=' . $ip;
  $response = $client->request('GET', $url, [
    'headers' => [
      'x-rapidapi-host' => 'ip-to-location1.p.rapidapi.com',
      'x-rapidapi-key' => getenv("RAPIDAPI_KEY"),
    ],
  ]);
  $location = json_decode($response->getBody());
  $city = $location->geo->city;
  $ll = $location->geo->ll;
  $country = $location->geo->country;
  $country_name = (new ISO3166)->alpha2($country)["name"];
  $location_str = htmlspecialchars($city)
    . ", " . htmlspecialchars($country_name)
    . ' <span class="flag">' . countryCodeToFlag($country) . "</span>, "
    . latlong($ll);
  return $location_str;
}
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@200&display=swap" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <link rel="icon" href="favicon.ico">
    <title>Home | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header($user); ?>
        </header>
        <div class="stack home">
          <div class="stack box">
            <div class="cluster">
              <?php if ($user->tfa === null) { echo '
              <span class="box small">
                <a href="tfa_setup.php" class="no-underline">Setup 2FA</a>
              </span>';
              } else { echo '
              <span class="box small">
                <a href="api.php" class="no-underline">API</a>
              </span>';
              }?>
              <span class="box small">
                <a href="logs.php" class="no-underline">Logs</a>
              </span>
            </div>
            <h1>Home</h1>
            <p><strong>Favourite movie:</strong> <?php display(decrypt($user->movie)); ?></p>
            <p><strong>IP address location:</strong> <?php echo location($user->ip); ?></p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>