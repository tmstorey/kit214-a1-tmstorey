<?php
class ViewJson {
  public function output($logs) {
    $json = json_encode($logs, JSON_PRETTY_PRINT);
    echo "<pre>" . $json . "</pre>";
  }
}
?>