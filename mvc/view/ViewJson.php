<?php
class ViewJson {
  /**
   * Displays JSON-encoded view of logs.
   *
   * @param array $logs Logs array
   *
   * @return void
   */
  public function output($logs) {
    $json = json_encode($logs, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES);
    echo "<pre>" . $json . "</pre>";
  }
}
?>