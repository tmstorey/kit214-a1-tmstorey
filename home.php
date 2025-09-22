<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require 'crypto.php';

if ( isset($_SESSION['user_id']) ) {
  $con = new mysqli("localhost", getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DATABASE"));
  $stmt = $con->prepare("SELECT * FROM users WHERE id = ?");
  $stmt->bind_param('s', $_SESSION['user_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  if ($result) {
    $user = $result->fetch_object();
  } else {
    header("Location: login.php");
  }
} else {
  header("Location: login.php");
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
      <div class="hero form-container">
        <header class="cluster page-header">
          <a href="index.html"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <nav class="cluster page-nav">
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
          </nav>
        </header>
        <div class="stack box">
          <h1>Home</h1>
          <p>Favourite movie: <?php echo decrypt($user->movie); ?>
        </div>
      </div>
    </div>
  </body>
</html>