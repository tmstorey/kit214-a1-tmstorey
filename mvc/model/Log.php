<?php

class Log implements JsonSerializable {
  public $id;
  public $timestamp;
  public $ip;
  public $url;
  public $username;
  public $allowed;
  
  public function __construct() {
    $this->timestamp = date("c", strtotime($this->timestamp));
    $this->allowed = $this->allowed == 1;
  }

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