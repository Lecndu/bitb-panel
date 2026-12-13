<?php

require_once __DIR__ . '/Request.php';
require_once __DIR__ . '/Response.php';
require_once __DIR__ . '/Render.php';

final class Router
{
  private static array $routes = [];
  private static string $prefix;

  public function __construct(string $prefix)
  {
    Router::$prefix = $prefix;
  }

  /**
   * Register a new route
   * @param string $method HTTP method (GET, POST, etc.)
   * @param string $path URL path
   * @param array $action Array containing [controllerName, actionName]
   * @return void
   */
  public function add(string $method, string $path, array $action, string $folder = null): self
  {
    if (!isset(Router::$routes[$method]))
      Router::$routes[$method] = [];

    if (!isset(Router::$routes[$method][$path]))
      Router::$routes[$method][$path] = ["controller" => $action[0], "action" => $action[1], "folder" => $folder];

    return $this;
  }

  private function callController(string $controllerName, string $actionName, string $folder = null): void
  {
    $controllerPath = $folder ? "/../../src/controllers/" . $folder . "/" . $controllerName . ".php" : "/../../src/controllers/" . $controllerName . ".php";
    require_once __DIR__ . $controllerPath;

    $controller = new $controllerName();
    $controller->$actionName(new Request(), new Response(), new Render());
  }

  public function dispatch(string $method, string $path): void
  {
    // Remove the prefix from the path
    $path = str_replace(Router::$prefix, '', $path);

    // Check if the route exists
    if (isset(Router::$routes[$method][$path])) {
      $controllerName = Router::$routes[$method][$path]["controller"];
      $actionName = Router::$routes[$method][$path]["action"];
      $folder = Router::$routes[$method][$path]["folder"];

      $this->callController($controllerName, $actionName, $folder);
      return;
    }

    require_once __DIR__ . "/../../src/views/error/404.php";
  }

  public function get(string $path, array $action, string $folder = null)
  {
    return $this->add('GET', $path, $action, $folder);
  }

  public function post(string $path, array $action, string $folder = null)
  {
    return $this->add('POST', $path, $action, $folder);
  }

  public function put(string $path, array $action, string $folder = null)
  {
    return $this->add('PUT', $path, $action, $folder);
  }

  public function delete(string $path, array $action, string $folder = null)
  {
    return $this->add('DELETE', $path, $action, $folder);
  }

  public function patch(string $path, array $action, string $folder = null)
  {
    return $this->add('PATCH', $path, $action, $folder);
  }

  public function options(string $path, array $action, string $folder = null)
  {
    return $this->add('OPTIONS', $path, $action, $folder);
  }

  public function any(string $path, array $action, string $folder = null)
  {
    $this->add('GET', $path, $action, $folder);
    $this->add('POST', $path, $action, $folder);
    $this->add('PUT', $path, $action, $folder);
    $this->add('DELETE', $path, $action, $folder);
    $this->add('PATCH', $path, $action, $folder);
    return $this->add('OPTIONS', $path, $action, $folder);
  }

  public static function getPrefix()
  {
    return Router::$prefix;
  }
}
