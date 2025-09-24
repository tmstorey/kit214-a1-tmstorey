<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require 'crypto.php';
require 'util.php';

$user = logged_in_user();

if ( $user === null ) {
  header("HTTP/1.1 401 Unauthorized");
  include '401.php';
  exit;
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
            <h1>Home</h1>
            <p>Favourite movie: <?php display(decrypt($user->movie)); ?></p>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>