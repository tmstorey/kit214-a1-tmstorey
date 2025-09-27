<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require 'util.php';
include_once("mvc/controller/Controller.php");

$db = get_db();
$user = logged_in_user($db);

logged_in_or_401($user, $db);
log_request(true, $user, $db);

$controller = new Controller();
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
    <title>Logs page | AssignmentONE</title>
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
            <div class="center">
              <h1>Logs page</h1>
            </div>
            <hgroup>
              <div class="box">
                <?php $controller->execute(Controller::VIEW_JSON, Controller::ACTION_VIEW_ALL); ?>
              </div>
            </hgroup>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>