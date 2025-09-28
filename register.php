<?php
/**
 * Registration page.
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

use ZxcvbnPhp\Zxcvbn;

$db = get_db();
$user = logged_in_user($db);
if ( $user !== null ) {
  header("Location: home.php");
}
log_request(true, $user, $db);

$error = null;  // I miss you Option<T>
$select_stmt = $db->prepare("SELECT id FROM users WHERE username = ?");

/**
 * Returns user id corresponding to username. Used to look up already taken
 * usernames and login when registration is successful.
 *
 * @param   string      $username     Username
 * @global  mysqli_stmt $select_stmt  Prepared statement to SELECT user id
 *
 * @return int
 */
function get_id_from_username($username) {
  global $select_stmt;
  $select_stmt->bind_param('s', $username);
  $select_stmt->execute();
  $result = $select_stmt->get_result();
  $user = $result->fetch_object();
  if ($user === null) {
    return null;
  }
  return $user->id;
}

/**
 * Registers user.
 * 
 * @global  mysqli  $db       Database
 * @global  array   $_POST    POST parameters
 * @global  array   $_SESSION PHP session storage
 *
 * @return void
 */
function register() {
  global $db;

  if ( !isset( $_POST['username'] ) || !isset( $_POST['password'] ) || !isset( $_POST['movie'] ) || !isset( $_POST['ip'] ) ) {
    $error = "Error registering.";
    return;
  }

  $zxcvbn = new Zxcvbn();
  $strength = $zxcvbn->passwordStrength($_POST['password'], [$_POST['username'], "Assignment", "ONE"]);
  if ($strength['score'] < 2) {
    $error = "Password too weak.";
    return;
  }

  $username = htmlspecialchars($_POST['username']);
  $id = get_id_from_username($username);
  if ($id !== null) {
    $error = "Username already taken: " . $username;
    return;
  }

  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $movie = encrypt($_POST['movie']);
  $ip = htmlspecialchars($_POST['ip']);

  $insert_stmt = $db->prepare("INSERT INTO users (username, password, movie, ip) VALUES (?, ?, ?, ?)");
  $insert_stmt->bind_param('ssss', $username, $password, $movie, $ip);
  $insert_stmt->execute();

  usleep(10000);
  $id = get_id_from_username($_POST['username']);
  $_SESSION['user_id'] = $id;
  $_SESSION['registration'] = true;
  header("Location: tfa_setup.php");
}

if ( ! empty( $_POST ) ) {
  register();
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
          <input id="username" type="text" name="username" placeholder="Username" required>
          <div class="stack close">
            <input id="password" type="password" name="password" placeholder="Password" required>
            <meter id="password-meter" class="hidden" min="-1" low="2" high="2" max="4" optimum="4" value="-1">Weak</meter>
          </div>
          <input type="text" name="movie" placeholder="Favourite movie" autocomplete="off" required>
          <div class="stack close">
            <input type="text" id="ip" name="ip" placeholder="IP address" required>
            <div class="cluster checkbox-div hidden">
              <input type="checkbox" id="fill-ip" name="fill-ip" autocomplete="off" value="<?php echo $_SERVER['REMOTE_ADDR'] ?>"/>
              <label for="fill-ip">Use current IP address</label>
            </div>
          </div>
          <div class="stack box error <?php echo $error ? "": "hidden"; ?>">
            <p id="password-error">
            <?php
              if ($error !== null) {
                display($error);
              }
            ?>
            </p>
          </div>
          <input type="submit" value="Register" class="button">
        </form>
      </div>
    </div>
    <script src="js/register.js"></script>
    <script defer src="js/external/zxcvbn.js"></script>
  </body>
</html>
