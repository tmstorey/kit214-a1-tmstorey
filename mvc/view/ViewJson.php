<?php
class ViewJson {
  public function output($logs) {
    $json = json_encode($logs, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES);
    echo "<pre>" . $json . "</pre>";
  }
}
?>