<?php
/**
 * Login page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

session_start();
require 'util.php';

$error = false;
log_request(true);

if ( ! empty( $_POST ) ) {
  if ( isset( $_POST['username'] ) && isset( $_POST['password'] ) ) {
    $db = get_db();
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param('s', $_POST['username']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
      $user = $result->fetch_object();
      
      if ( $user && password_verify( $_POST['password'], $user->password ) ) {
        if ( $user->tfa !==null) {
          $_SESSION['unauthenticated_id'] = $user->id;
          header("Location: tfa.php");
        } else {
          $_SESSION['user_id'] = $user->id;
          header("Location: home.php");
        }
      } else {
        $error = true;
      }
    } else {
      $error = true;
    }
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
    <title>Login | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero form-container">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header(); ?>
        </header>
        <form action="" method="post" class="stack box">
          <h1>Login</h1>
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <?php
            if ($error) {
              echo '<div class="stack box error"><p>Incorrect username or password</p></div>';
            }
          ?>
          <input type="submit" value="Login" class="button">
        </form>
      </div>
    </div>
  </body>
</html>
