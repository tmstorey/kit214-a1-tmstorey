<?php

/**
 * Log object, initialized with data from database.
 */
class Log implements JsonSerializable {
  public $id;
  public $timestamp;
  public $ip;
  public $url;
  public $username;
  public $allowed;
  
  /**
   * Constructor. Fixes format of timestamp and converts allowed to bool.
   *
   * @return void
   */
  public function __construct() {
    $this->timestamp = date("c", strtotime($this->timestamp));
    $this->allowed = $this->allowed == 1;
  }
  
  /**
   * Serializes to JSON as associative array rather than PHP object.
   *
   * @return array
   */
  public function jsonSerialize() {
    $array = [
      "id"        => $this->id,
      "timestamp" => $this->timestamp,
      "ip"        => $this->ip,
      "url"       => $this->url,
      "username"  => $this->username,
      "allowed"   => $this->allowed,
    ];
    return $array;
  }
}

?>