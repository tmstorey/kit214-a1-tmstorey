<?php
$url = "https://asciified.thelicato.io/api/v2/ascii?text=" . rawurlencode($_GET["text"]) . "&font=" . rawurlencode($_GET["font"]);
$ascii = file_get_contents($url);
echo htmlspecialchars($ascii);
?>
