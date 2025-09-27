<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
include_once("util.php");
include_once("mvc/controller/Controller.php");

$db = get_db();
$user = logged_in_user($db);

logged_in_or_401($user, $db);
log_request(true, $user, $db);

$controller = new Controller();

$view = Controller::VIEW_TABLE;
$format ="table";
if (isset( $_GET['format'] )) {
  $format = $_GET['format'];
}
if ($format == "list") {
  $view = Controller::VIEW_LIST;
} elseif ($format == "json") {
  $view = Controller::VIEW_JSON;
}

$action = Controller::ACTION_VIEW_ALL;
$ip = null;
if (isset( $_GET['ip'] )) {
  $action = Controller::ACTION_VIEW_BY_IP;
  $ip = $_GET['ip'];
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
    <title>Logs | AssignmentONE</title>
  </head>
  <body>
    <div class="main">
      <div class="hero">
        <header class="cluster page-header">
          <a href="index.php"><img src="assets/logo.svg" class="logo-header" height="60"></a>
          <?php page_header($user); ?>
        </header>
        <div class="stack home">
          <div class="box stack cover">
            <div class="stack">
            <p><a href="home.php">Home</a> &gt; Logs</p>
            <h1>Logs</h1>
              <div class="cluster">
                <span class="box small">
                  <a href="logs.php?format=table<?php echo $ip ? "&ip=" . $ip : ""; ?>"
                    class="no-underline">Table</a>
                </span>
                <span class="box small">
                  <a href="logs.php?format=list<?php echo $ip ? "&ip=" . $ip : ""; ?>"
                    class="no-underline">List</a>
                </span>
                <span class="box small">
                  <a href="logs.php?format=json<?php echo $ip ? "&ip=" . $ip : ""; ?>"
                    class="no-underline">JSON</a>
                </span>
              </div>
              <form action="" method="get" class="cluster">
                <input type="text" name="ip" placeholder="Filter by IP address" value="<?php echo $ip ? $ip : ""; ?>" required>
                <input type="hidden" name="format" value="<?php echo $format; ?>" required>
                <input type="submit" value="Search" class="button">
                <a href="logs.php?<?php echo "&format=" . $format; ?>" class="button">Reset</a>
              </form>
            </div>
            <hgroup>
              <div class="box">
                <?php $controller->execute($view, $action, $ip); ?>
              </div>
            </hgroup>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>