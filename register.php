<?php
session_start();

require 'crypto.php';
require 'util.php';

function get_id_from_username($db, $username) {
  $select_stmt = $db->prepare("SELECT id FROM users WHERE username = ?");
  $select_stmt->bind_param('s', $username);
  $select_stmt->execute();
  $result = $select_stmt->get_result();
  $user = $result->fetch_object();
  if ($user === null) {
    return null;
  }
  return $user->id;
}

$error = null;  // I miss you Option<T>
$user = logged_in_user();

if ( $user !== null ) {
  header("Location: home.php");
} else {
  if ( ! empty( $_POST ) ) {
    if ( isset( $_POST['username'] ) && isset( $_POST['password'] ) && isset( $_POST['movie'] ) && isset( $_POST['ip'] ) ) {
      $con = new mysqli("localhost", getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DATABASE"));
      $id = get_id_from_username($con, $_POST['username']);
      if ($id === null) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $movie = encrypt($_POST['movie']);
        $insert_stmt = $con->prepare("INSERT INTO users (username, password, movie, ip) VALUES (?, ?, ?, ?)");
        $insert_stmt->bind_param('ssss', $_POST['username'], $password, $movie, $_POST['ip']);
        $insert_stmt->execute();
        usleep(10000);
        $id = get_id_from_username($con, $_POST['username']);
        $_SESSION['user_id'] = $id;
        header("Location: tfa.php");
      } else {
        $error = "Username already taken: " . $_POST['username'];
      }
    } else {
      $error = "Error registering.";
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
    <title>Register | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero form-container">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header(); ?>
        </header>
        <form action="" method="post" class="stack box">
          <h1>Register</h1>
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <input type="text" name="movie" placeholder="Favourite movie" required>
          <input type="text" id="ip" name="ip" placeholder="IP address" required>
          <div class="cluster checkbox-div hidden">
            <input type="checkbox" id="fill-ip" name="fill-ip" value="<?php echo $_SERVER['REMOTE_ADDR'] ?>"/>
            <label for="fill-ip">Use current IP address</label>
          </div>
          <?php
            if ($error !== null) {
              echo '<div class="stack box error"><p>' . $error . '</p></div>';
            }
          ?>
          <input type="submit" value="Register" class="button">
        </form>
      </div>
    </div>
    <script src="fill_ip.js"></script>
  </body>
</html>
