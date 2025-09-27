<?php
include_once("/var/www/html/util.php");
include_once("Log.php");

class Model {
  public function getLogs() {
    $db = get_db();

    $sql = "SELECT * FROM log";
    $result = $db->query($sql);

    $arr = array();
    while($row = $result->fetch_object("Log")) {
      $arr[] = $row;
    }
    return $arr;
  }

  public function getLogsByIp($ip) {
    $db = get_db();
    
    $stmt = $db->prepare("SELECT * FROM log WHERE ip = ?");
    $stmt->bind_param('s', $ip);
    $stmt->execute();
    $result = $stmt->get_result();

    $arr = array();
    while($row = $result->fetch_object("Log")) {
      $arr[] = $row;
    }
    return $arr;
  }
}