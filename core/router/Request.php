<?php

require_once __DIR__ . "/../session/Session.php";

final class Request
{
  private $Session;

  public function __construct()
  {
    $this->Session = new Session();
  }

  public function session()
  {
    return $this->Session;
  }

  public function method(string $method)
  {
    return strtolower($_SERVER["REQUEST_METHOD"]) === strtolower($method);
  }

  public function getBody()
  {
    $body = [];

    if ($this->method("get")) {
      foreach ($_GET as $key => $value)
        $body[$key] = filter_input(INPUT_GET, $key, FILTER_SANITIZE_SPECIAL_CHARS);
    }

    if ($this->method("post")) {
      foreach ($_POST as $key => $value)
        $body[$key] = filter_input(INPUT_POST, $key, FILTER_SANITIZE_SPECIAL_CHARS);
    }

    return $body;
  }
}
