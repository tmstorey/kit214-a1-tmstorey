<?php
/**
 * Recovery code input page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
session_start();

require 'util.php';

$error = null;
$db = get_db();
$user = logged_in_user();
$user = get_unauthenticated_user($db);
log_request(true, $user, $db);
if( $user->tfa == null ) {
  header("Location: home.php");
}

if ( ! empty( $_POST ) && isset( $_POST['recovery'] ) ) {
  $stmt = $db->prepare("SELECT * FROM recovery WHERE user_id = ?");
  $stmt->bind_param('s', $_SESSION['unauthenticated_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  
  $code_id = -1;
  while($row = $result->fetch_assoc()) {
    if(password_verify($_POST['recovery'], $row["code"])) {
      $code_id = $row["id"];
    }
  }

  if ($code_id != -1) {
    // Delete used code
    $del_stmt = $db->prepare("DELETE FROM recovery WHERE id=?;");
    $del_stmt->bind_param('i', $code_id);
    $del_stmt->execute();

    $_SESSION['user_id'] = $_SESSION['unauthenticated_id'];
    unset($_SESSION['unauthenticated_id']);
    header("Location: home.php");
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
    <title>Recover account | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero form-container">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header($user); ?>
        </header>
        <form action="" method="post" class="stack box">
          <h1>Recover account</h1>
          <input type="text" name="recovery" placeholder="Recovery code" required>
          <input type="submit" value="Recover" class="button">
        </form>
      </div>
    </div>
  </body>
</html>
