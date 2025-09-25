<?php
if (strpos($_SERVER['REQUEST_URI'], 'util.php')) {
  header("HTTP/1.1 404 Not Found");
  include '404.php';
  exit;
}

function get_db() {
  $db = new mysqli("localhost", getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DATABASE"));
  return $db;
}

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

function tfa_or_403($user, $db = null) {
  if ($db === null) {
    $db = get_db();
  }
  if ( $user == null || $user->tfa === null ) {
    log_request(false, $user, $db);
    header("HTTP/1.1 403 Forbidden");
    include '403.php';
    exit;
  }
}

function display($unescaped) {
  echo htmlspecialchars($unescaped);
}

function page_header($user = null) {
  if ($user === null) {
    echo '<nav class="cluster page-nav">
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
      </nav>';
  } else {
    echo '<nav class="cluster page-nav">
        <a href="home.php"><strong>' . htmlspecialchars($user->username) . '</strong></a>
        <a href="logout.php">Logout</a>
      </nav>';
  }
}

?>