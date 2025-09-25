<?php
if (strpos($_SERVER['REQUEST_URI'], 'util.php')) {
  header("HTTP/1.1 404 Not Found");
  include '404.php';
  exit;
}

function log_request() {
  //todo
  return null;
}

function get_db() {
  $db = new mysqli("localhost", getenv("DB_USER"), getenv("DB_PASSWORD"), getenv("DATABASE"));
  return $db;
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