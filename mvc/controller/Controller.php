<?php
include_once("/var/www/html/mvc/model/Model.php");
include_once("/var/www/html/mvc/view/ViewJson.php");
include_once("/var/www/html/mvc/view/ViewList.php");
include_once("/var/www/html/mvc/view/ViewTable.php");

class Controller
{
  public const ACTION_VIEW_ALL = 1;
  public const ACTION_VIEW_BY_IP = 2;
  public const VIEW_JSON = 3;
  public const VIEW_LIST = 4;
  public const VIEW_TABLE = 5;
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

    if ($view == self::VIEW_JSON) {
      $view = new ViewJson();
    } elseif ($view == self::VIEW_LIST) {
      $view = new ViewList();
    } elseif ($view == self::VIEW_TABLE) {
      $view = new ViewTable();
    } else {
      return null;
    }

    $view->output($logs);
  }
}

?>