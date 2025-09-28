<?php
class ViewTable {
  /**
   * Displays HTML table view of logs.
   *
   * @param array $logs Logs array
   *
   * @return void
   */
  public function output($logs) {
    $thead = '<thead>
      <tr>
        <td>ID</td>
        <td>Timestamp</td>
        <td>IP address</td>
        <td>URL<span class="invisible">.php&format=table&ip=222.222.222.222</span></td>
        <td>Username</td>
        <td>Access</td>
      </tr>
    </thead>';
    $tbody = "<tbody>\n";
    foreach ($logs as $n => $log) {
      $tr = "<tr>";
      $tr = $tr . "<td>" . $log->id . "</td>";
      $tr = $tr . "<td>" . $log->timestamp . "</td>";
      $tr = $tr . "<td>" . $log->ip . "</td>";
      $tr = $tr . "<td>" . $log->url . "</td>";
      $tr = $tr . "<td>" . $log->username . "</td>";
      $tr = $tr . ($log->allowed ? "<td>Allowed</td>" : '<td class="denied">Denied</td>');
      $tbody = $tbody . $tr . "</tr>\n";
    }
    echo "<table>". $thead . $tbody . "\n</tbody>\n</table>";
  }
}
?>