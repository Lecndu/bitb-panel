<?php
require_once __DIR__ . '/../../core/router/Router.php';

final class Render
{
  private string $layout = "default";
  private array $sections = [];
  private $Session;

  public function __construct()
  {
    $this->Session = new Session();
  }

  public function setLayout(string $layout)
  {
    $this->layout = $layout;

    return $this;
  }

  public function section(string $section)
  {
    return $this->sections[$section] ?? "";
  }

  public function start()
  {
    ob_start();
  }

  public function end(string $section)
  {
    $this->sections[$section] = ob_get_clean();
  }

  public function withView(string $view, array $data = [])
  {
    if (!$this->layout)
      $this->layout = 'default';

    if (!file_exists(__DIR__ . "/../../src/views/$view.php"))
      die("View $view not found");

    if (!file_exists(__DIR__ . "/../../src/views/layouts/$this->layout.php"))
      die("Layout $this->layout not found");

    extract($data);
    require_once __DIR__ . "/../../src/views/$view.php";
    require_once __DIR__ . "/../../src/views/layouts/$this->layout.php";
  }

  public function assign(string $key, $value)
  {
    $this->sections[$key] = $value;
  }

  public function session()
  {
    return $this->Session;
  }

  public function prefix()
  {
    return Router::getPrefix();
  }
}
