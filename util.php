<?php
if (strpos($_SERVER['REQUEST_URI'], 'util.php')) {
  header("HTTP/1.1 404 Not Found");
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