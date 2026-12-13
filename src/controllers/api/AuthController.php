<?php
class AuthController
{
  public function login(Request $request, Response $response, Render $render)
  {
    if ($request->session()->get("user"))
      return $response->redirect($render->prefix() . "/dashboard");

    $payload = $request->getBody();
    $username = $payload["username"];
    $password = $payload["password"];

    if ($password !== $_ENV["USER_PASSWORD"] || $username !== $_ENV["USER_NAME"])
      return $response->json(["message" => "Não foi possível logar com esse usuário"]);

    $request->session()->set("user", $_ENV["USER_NAME"]);

    return $response->json(["message" => "Logado com sucesso", "redirect" => "dashboard"]);
  }

  public function logout(Request $request, Response $response, Render $render)
  {
    if (!$request->session()->get("user"))
      return $response->redirect($render->prefix());

    $request->session()->destroy();

    return $response->redirect($render->prefix());
  }
}
