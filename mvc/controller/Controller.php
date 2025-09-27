<?php
include_once("/var/www/html/mvc/model/Model.php");
include_once("/var/www/html/mvc/view/ViewJson.php");
include_once("/var/www/html/mvc/view/ViewList.php");
include_once("/var/www/html/mvc/view/ViewTable.php");

/**
 * Controller object. Displays data in view based on parameters passed to
 * execute() function.
 */
class Controller
{
  public const ACTION_VIEW_ALL = 1;
  public const ACTION_VIEW_BY_IP = 2;
  public const VIEW_JSON = 3;
  public const VIEW_LIST = 4;
  public const VIEW_TABLE = 5;
  public $model;

  /**
   * Constructor. Initializes a model.
   *
   * @return void
   */
  public function __construct()
  {
    $this->model = new Model();
  }

  /**
   * Displays data in view based on parameters $view and $action.
   *
   * @param int         $view   Constant corresponding to view used
   * @param int         $action Constant corresponding to action used
   * @param string|null $ip   IP address if using ACTION_VIEW_BY_IP
   *
   * @return void
   */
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