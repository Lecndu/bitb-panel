<?php
require_once __DIR__ . "/../session/Session.php";

class Response
{
  public function status(int $code)
  {
    http_response_code($code);

    return $this;
  }

  public function withHeader(string $key, string $value)
  {
    header("$key: $value");

    return $this;
  }

  public function redirect(string $url)
  {
    header("Location: $url");
  }

  public function json(array $data)
  {
    header('Content-Type: application/json');
    echo json_encode($data);

    return $this;
  }
}
