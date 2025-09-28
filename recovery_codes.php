<?php
/**
 * Recovery codes setup page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();

require 'util.php';

$db = get_db();
$user = logged_in_user($db);
logged_in_or_401($user, $db);
log_request(true, $user, $db);

/**
 * Generates 2FA recovery codes
 *
 * @return array
 */
function generate_codes() {
  $arr = array();
  for ($i = 1; $i <= 10; $i++) {
    $bytes = random_bytes(8);
    $hex = bin2hex($bytes);
    $arr[] = $hex;
  }
  $arr = substr_replace($arr, "-", 12, 0);
  $arr = substr_replace($arr, "-", 8, 0);
  $arr = substr_replace($arr, "-", 4, 0);
  return $arr;
}

/**
 * Saves 2FA recovery codes to database
 *
 * @param   mysqli  $db     Database connection
 * @param   array   $codes  2FA recovery codes
 * 
 * @return  void
 */
function save_codes($db, $user, $codes) {
  $insert_stmt = $db->prepare("INSERT INTO recovery (user_id, code) VALUES (?, ?)");
  foreach ($codes as $n => $code) {
    $hash = password_hash($code, PASSWORD_DEFAULT);
    $insert_stmt->bind_param('is', $user->id, $hash);
    $insert_stmt->execute();
  }
}

/**
 * Displays 2FA recovery codes as HTML list
 *
 * @param   array $codes  2FA recovery codes
 * @return  void
 */
function display_codes($codes) {
    $lis = '<ul class="undotted-list">';
    foreach ($codes as $n => $code) {
      $lis = $lis . "<li>" . $code . "</li>\n";
    }
    echo $lis . "\n</ul>";
}

if( !isset($_SESSION['registration']) || $_SESSION['registration'] == false ) {
  header("Location: home.php");
} else {
  $codes = generate_codes();
  save_codes($db, $user, $codes);
  $codes_2 = array_splice($codes, 5);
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
    <title>Recovery codes | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header($user); ?>
        </header>
        <div class="stack cover almost-fullscreen">
          <hgroup class="stack box center">
            <h1>Recovery codes</h1>
            <p>
              Save these recovery codes somewhere secure, so you can access your
              account in the event you lose access to your 2FA codes.
            </p>
            <div class="switcher recovery-codes">
              <div>
                <div><?php display_codes($codes); ?></div>
              </div>
              <div>
                <div><?php display_codes($codes_2); ?></div>
              </div>
            </div>
            <p>
              <a href="home.php" class="button">
                <?php 
                  if (isset($_SESSION['registration']) && $_SESSION['registration'] == true) {
                    echo "Finish setup";
                    unset($_SESSION['registration']);
                  } else {
                    echo "Return Home";
                  }
                ?>
              </a>
            </p>
          </hgroup>
        </div>
      </div>
    </div>
  </body>
</html>
