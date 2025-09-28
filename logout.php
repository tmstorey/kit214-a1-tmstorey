<?php
/**
 * Logout page.
 *
 * @author  TM Storey <tmstorey@utas.edu.au>
 */

session_start();
session_destroy();
header("Location: login.php");
?>