<?php
/**
 * 2FA login page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();

require 'util.php';
require 'crypto.php';
require __DIR__ . '/vendor/autoload.php';

$error = null;
$db = get_db();
$user = get_unauthenticated_user($db);
if( $user == null ) {
  header("Location: login.php");
}
log_request(true, $user, $db);

$tfa = new RobThree\Auth\TwoFactorAuth(
  $issuer = "AssignmentONE",
  $digits = 6,
  $period = 30,
  $algorithm = "sha256"
);

if ( ! empty( $_POST ) && isset( $_POST['tfa'] ) ) {
  $timeslice = 0;
  $secret = decrypt($user->tfa);
  $result = $tfa->verifyCode($secret, $_POST['tfa'], $discrepancy = 1, $time = null, $timeslice);
  if ($result == true && $timeslice >= $user->timeslice) {
    $_SESSION['user_id'] = $user->id;
    unset($_SESSION['unauthenticated_id']);
    $insert_stmt = $db->prepare("UPDATE users SET timeslice = ? WHERE id = ?");
    $insert_stmt->bind_param('ii', $timeslice, $user->id);
    $insert_stmt->execute();
    header("Location: home.php");
  } else {
    $error = "Incorrect code.";
  }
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
    <title>2FA | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero form-container">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header(null); ?>
        </header>
        <form action="" method="post" class="stack box">
          <?php
            if ($error !== null) {
              echo '<div class="stack box error"><p>' . $error . '</p></div>';
            }
          ?>
          <h1>Enter 2FA code</h1>
          <input type="text" name="tfa" maxlength="6" placeholder="・・・・・・" class="tfa" autocomplete="off" required>
          <input type="submit" value="Verify" class="button">
          <p class="center"><a href="recover.php" class="no-underline">Use recovery code</a></p>
        </form>
      </div>
    </div>
  </body>
</html>
