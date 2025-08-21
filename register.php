<?php
if ( ! empty( $_POST ) ) {
  if ( isset( $_POST['username'] ) && isset( $_POST['password'] ) && isset( $_POST['address'] ) ) {
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $con = new mysqli("localhost", $_ENV["DB_USER"], $_ENV["DB_PASSWORD"], $_ENV["DATABASE"]);
    $stmt = $con->prepare("INSERT INTO users (username, password, ip) VALUES (?, ?, ?)");
    $stmt->bind_param('sss', $_POST['username'], $password, $_POST['ip']);
    $stmt->execute();
    header("Location: index.html");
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
          <a href="index.html"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <nav class="cluster page-nav">
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
          </nav>
        </header>
        <form action="" method="post" class="stack box">
         <h1>Register</h1>
          <input type="text" name="username" placeholder="Username" required>
          <input type="password" name="password" placeholder="Password" required>
          <input type="text" name="movie" placeholder="Favourite movie" required>
          <input type="text" name="ip" placeholder="IP address" required>
          <input type="submit" value="Register" class="button">
        </form>
      </div>
    </div>
  </body>
</html>
