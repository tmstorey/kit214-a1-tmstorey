<?php
include_once("/var/www/html/mvc/model/Model.php");
include_once("/var/www/html/mvc/view/ViewJson.php");

class Controller
{
  public const ACTION_VIEW_ALL = 1;
  public const ACTION_VIEW_BY_IP = 2;
  public const VIEW_TABLE = 3;
  public const VIEW_LIST = 4;
  public const VIEW_JSON = 5;
  public $model;

  public function __construct()
  {
    $this->model = new Model();
  }

  public function execute($view, $action, $ip = null)
  {
    if ($action == self::ACTION_VIEW_ALL) {
      $logs = $this->model->getLogs();
    } elseif ($action == self::ACTION_VIEW_BY_IP) {
      $logs = $this->model->getLogsByIp($ip);
    } else {
      return null;
    }

    if ($view == self::VIEW_TABLE) {
      // $view = new ViewTable();
      return null;
    } elseif ($view == self::VIEW_LIST) {
      // $view = new ViewList();
      return null;
    } elseif ($view == self::VIEW_JSON) {
      $view = new ViewJson();
    } else {
      return null;
    }

    $view->output($logs);
  }
}

?>