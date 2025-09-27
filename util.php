<?php
/**
 * General utilities.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */


// 404 if page is accessed directly
if (strpos($_SERVER['REQUEST_URI'], 'util.php')) {
  header("HTTP/1.1 404 Not Found");
  include '404.php';
  exit;
}

/**
 * Initializes database connection
 *
 * @return mysqli
 */
function get_db() {
  $db = new mysqli("localhost", getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DATABASE"));
  return $db;
}

/**
 * Logs page request
 *
 * @param   bool        $allowed  Whether the request was allowed
 * @param   object|null $user     User object
 * @param   mysqli|null $db       Database connection
 * @global  array       $_SERVER  PHP server information
 *
 * @return void
 */
function log_request($allowed, $user = null, $db = null) {
  if ($db === null) {
    $db = get_db();
  }
  if ($user === null) {
    $user = logged_in_user($db);
  }
  $username = null;
  if ($user !== null) { // Option::or() weeps softly
    $username = $user->username;
  }
  $stmt = $db->prepare("INSERT INTO log (ip, url, username, allowed) VALUES (?, ?, ?, ?)");
  $stmt->bind_param('sssi', $_SERVER['REMOTE_ADDR'], $_SERVER['REQUEST_URI'], $username, $allowed);
  $stmt->execute();
}

/**
 * Gets logged in user
 *
 * @param   mysqli|null $db       Database connection
 * @global  array       $_SESSION PHP session storage
 *
 * @return object|null
 */
function logged_in_user($db = null) {
  if ( isset($_SESSION['user_id']) ) {
    if ($db === null) {
      $db = get_db();
    }
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param('s', $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
      $user = $result->fetch_object();
      return $user;
    }
  }
  return null;
}

/**
 * Gets user that has not yet authenticated with 2FA
 *
 * @param   mysqli|null $db       Database connection
 * @global  array       $_SESSION PHP session storage
 *
 * @return object|null
 */
function get_unauthenticated_user($db = null) {
  if ( isset($_SESSION['unauthenticated_id']) ) {
    if ($db === null) {
      $db = get_db();
    }
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param('s', $_SESSION['unauthenticated_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result) {
      $user = $result->fetch_object();
      return $user;
    }
  }
}

/**
 * Returns 401 error and exits if there is not a logged in user. Logs failed
 * requests.
 *
 * @param object|null $user User object
 * @param mysqli|null $db   Database connection
 *
 * @return void
 */
function logged_in_or_401($user, $db = null) {
  if ($db === null) {
    $db = get_db();
  }
  if ( $user === null ) {
    log_request(false, $user, $db);
    header("HTTP/1.1 401 Unauthorized");
    include '401.php';
    exit;
  }
}

/**
 * Returns 403 error and exits if there is not a logged in user or the user
 * does not have 2FA enabled. Logs failed requests.
 *
 * @param object|null $user User object
 * @param mysqli|null $db   Database connection
 *
 * @return void
 */
function tfa_or_403($user, $db = null) {
  if ($db === null) {
    $db = get_db();
  }
  if ( $user === null || $user->tfa === null ) {
    log_request(false, $user, $db);
    header("HTTP/1.1 403 Forbidden");
    include '403.php';
    exit;
  }
}

/**
 * Escapes HTML characters in strings and then displays them
 *
 * @param string  $unescaped  Unescaped string
 *
 * @return string
 */
function display($unescaped) {
  echo htmlspecialchars($unescaped);
}

/**
 * Displays links in page header depending on whether the user is logged in
 *
 * @param object|null $user User object
 *
 * @return void
 */
function page_header($user = null) {
  if ($user === null) {
    echo '<nav class="cluster page-nav">
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      </nav>';
  } else {
    $username = htmlspecialchars($user->username);
    echo '<nav class="cluster page-nav">
        <a href="home.php"><strong>' . $username . '</strong></a>
        <a href="logout.php">Logout</a>
      </nav>';
  }
}

?>