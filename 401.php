<?php
/**
 * 401 page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

if (session_status() === PHP_SESSION_NONE) {
  session_start();
  require 'util.php';
}
$user = logged_in_user();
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
    <title>Unauthorised | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header($user); ?>
        </header>
        <div class="center whitespace">
          <div class="stack box">
            <h1>Unauthorised</h1>
            <p>You need to be logged in to access this page.</p>
            <p>
              <a href="login.php" class="button">Login</a>
            </p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>
