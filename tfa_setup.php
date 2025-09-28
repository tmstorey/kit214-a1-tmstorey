<?php
/**
 * 2FA setup page.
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
$user = logged_in_user($db);
logged_in_or_401($user, $db);
log_request(true, $user, $db);
if( $user->tfa != null ) {
  header("Location: home.php");
}

$tfa = new RobThree\Auth\TwoFactorAuth(
  $issuer = "AssignmentONE",
  $digits = 6,
  $period = 30,
  $algorithm = "sha256",
  $qrcodeprovider = new RobThree\Auth\Providers\Qr\BaconQrCodeProvider(
    $borderWidth = 4,
    $backgroundColour = '#ffffff',
    $foregroundColour = '#480079',
    $format = 'svg'
  )
);

if ( ! empty( $_POST ) && isset( $_POST['secret'] ) && isset( $_POST['tfa'] ) ) {
  $timeslice = 0;
  $secret = $_POST['secret'];
  $result = $tfa->verifyCode($secret, $_POST['tfa'], $discrepancy = 1, $time = null, $timeslice);
  if ($result == true) {
    $insert_stmt = $db->prepare("UPDATE users SET tfa = ?, timeslice = ? WHERE id = ?");
    $insert_stmt->bind_param('sii', encrypt($secret), $timeslice, $user->id);
    $insert_stmt->execute();
    if( !isset($_SESSION['registration'])) {
      $_SESSION['registration'] = false;
    }
    header("Location: recovery_codes.php");
  } else {
    $error = "Incorrect code.";
  }
} else {
  $secret = $tfa->createSecret();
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
          <?php page_header($user); ?>
        </header>
        <form action="" method="post" class="stack box">
          <?php
            if ($error !== null) {
              echo '<div class="stack box error"><p>' . $error . '</p></div>';
            }
          ?>
          <h1>Enable 2FA</h1>
          <p>Scan the QR code and enter the 6-digit code in the box below.</p>
          <img src="<?php echo $tfa->getQRCodeImageAsDataUri($user->username, $secret); ?>" class="qr">
          <input type="hidden" name="secret" value="<?php echo $secret ?>" required>
          <input type="text" name="tfa" maxlength="6" placeholder="・・・・・・" class="tfa" autocomplete="off" required>
          <div class="cluster space-between">
            <a class="button" href="home.php">
              <?php 
                if (isset($_SESSION['registration']) && $_SESSION['registration'] == true) {
                  echo "Skip";
                } else {
                  echo "Return Home";
                }
              ?>
            </a>
            <input type="submit" value="Enable" class="button">
          </div>
        </form>
      </div>
    </div>
  </body>
</html>
