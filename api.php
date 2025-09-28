<?php
/**
 * Displays ASCII art using the asciified.thelicato.io API.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

session_start();
require 'util.php';

$db = get_db();
$user = logged_in_user($db);

logged_in_or_401($user, $db);
tfa_or_403($user, $db);
log_request(true, $user, $db);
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
    <title>API page | AssignmentONE</title>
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
            <p><a href="home.php">Home</a> &gt; API page</p>
            <div class="center">
              <h1>API page</h1>
              <p>Make ASCII art with <a href="https://asciified.thelicato.io/">asciified.thelicato.io</a></p>
            </div>
            <hgroup>
              <form id="input" class="stack center" action="javascript:void(0);">
                <textarea id="text" name="text" placeholder="Write your text here" rows="5" cols="60" required></textarea>
                <div class="cluster">
                  <label for="font">Font:</label>
                  <select name="font" id="font">
                    <option value="3D Diagonal">3D Diagonal</option>
                    <option value="3D-ASCII">3D-ASCII</option>
                    <option value="ANSI Regular">ANSI Regular</option>
                    <option value="ANSI Shadow">ANSI Shadow</option>
                    <option value="Acrobatic">Acrobatic</option>
                    <option value="Arrows">Arrows</option>
                    <option value="Basic">Basic</option>
                    <option value="Big Money-ne">Big Money-ne</option>
                    <option value="Big">Big</option>
                    <option value="Bigfig">Bigfig</option>
                    <option value="Block">Block</option>
                    <option value="Blocks">Blocks</option>
                    <option value="Bloody">Bloody</option>
                    <option value="Broadway KB">Broadway KB</option>
                    <option value="Broadway">Broadway</option>
                    <option value="Bulbhead">Bulbhead</option>
                    <option value="Caligraphy">Caligraphy</option>
                    <option value="Chiseled">Chiseled</option>
                    <option value="Chunky">Chunky</option>
                    <option value="Colossal">Colossal</option>
                    <option value="Computer">Computer</option>
                    <option value="Contessa">Contessa</option>
                    <option value="Cosmike">Cosmike</option>
                    <option value="Crawford">Crawford</option>
                    <option value="Crazy">Crazy</option>
                    <option value="Cursive">Cursive</option>
                    <option value="Cyberlarge">Cyberlarge</option>
                    <option value="Cybermedium">Cybermedium</option>
                    <option value="Cybersmall">Cybersmall</option>
                    <option value="Cygnet">Cygnet</option>
                    <option value="DOS Rebel">DOS Rebel</option>
                    <option value="Dancing Font">Dancing Font</option>
                    <option value="Def Leppard">Def Leppard</option>
                    <option value="Delta Corps Priest 1">Delta Corps Priest 1</option>
                    <option value="Diet Cola">Diet Cola</option>
                    <option value="Doh">Doh</option>
                    <option value="Doom">Doom</option>
                    <option value="Dot Matrix">Dot Matrix</option>
                    <option value="Double">Double</option>
                    <option value="Dr Pepper">Dr Pepper</option>
                    <option value="Efti Robot">Efti Robot</option>
                    <option value="Electronic">Electronic</option>
                    <option value="Elite">Elite</option>
                    <option value="Epic">Epic</option>
                    <option value="Fender">Fender</option>
                    <option value="Fire Font-k">Fire Font-k</option>
                    <option value="Fire Font-s">Fire Font-s</option>
                    <option value="Flower Power">Flower Power</option>
                    <option value="Fraktur">Fraktur</option>
                    <option value="Fuzzy">Fuzzy</option>
                    <option value="Gothic">Gothic</option>
                    <option value="Graceful">Graceful</option>
                    <option value="Graffiti">Graffiti</option>
                    <option value="Ivrit">Ivrit</option>
                    <option value="JS Stick Letters">JS Stick Letters</option>
                    <option value="Larry 3D">Larry 3D</option>
                    <option value="Lean">Lean</option>
                    <option value="Mini">Mini</option>
                    <option value="NScript">NScript</option>
                    <option value="Nancyj">Nancyj</option>
                    <option value="Ogre">Ogre</option>
                    <option value="Peaks Slant">Peaks Slant</option>
                    <option value="Puffy">Puffy</option>
                    <option value="Rammstein">Rammstein</option>
                    <option value="Rectangles">Rectangles</option>
                    <option value="Roman">Roman</option>
                    <option value="Rounded">Rounded</option>
                    <option value="Script">Script</option>
                    <option value="Shimrod">Shimrod</option>
                    <option value="Slant">Slant</option>
                    <option value="Small">Small</option>
                    <option value="Soft">Soft</option>
                    <option value="Speed">Speed</option>
                    <option value="Standard" selected>Standard</option>
                    <option value="Star Wars">Star Wars</option>
                    <option value="Stick Letters">Stick Letters</option>
                    <option value="Sub-Zero">Sub-Zero</option>
                    <option value="Swan">Swan</option>
                    <option value="Thin">Thin</option>
                    <option value="Trek">Trek</option>
                    <option value="Univers">Univers</option>
                    <option value="Varsity">Varsity</option>
                    <option value="Wavy">Wavy</option>
                    <option value="Weird">Weird</option>
                  </select>
                </div>
                <div class="cluster">
                  <input type="submit" value="Call API" class="button">
                  <a href="#" id="reset" class="button">Reset</a>
                </div>
              </form>
            </hgroup>
            <pre id="output" class="box center"></pre>
            <div id="working" class="hidden"></div>
          </div>
        </div>
      </div>
    </div>
    <?php include "asciified_fonts.php" ?>
    <script src="js/api.js"></script>
  </body>
</html>