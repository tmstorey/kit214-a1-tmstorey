<?php
class ViewList {
  /**
   * Displays HTML list of logs.
   *
   * @param array $logs Logs array
   *
   * @return void
   */
  public function output($logs) {
    $lis = "<ul>\n";
    foreach ($logs as $n => $log) {
      $li = "<li>";
      $li = $li . $log->id . ": ";
      $li = $li . $log->timestamp . ", ";
      $li = $li . $log->ip . ", ";
      $li = $li . $log->url . ", ";
      $li = $li . ($log->username ? $log->username : "null") . ", ";
      $li = $li . ($log->allowed ? "Allowed" : "Denied");
      $lis = $lis . $li . "</li>\n";
    }
    echo $lis . "\n</ul>";
  }
}
?>