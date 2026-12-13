<?php

class AuthController
{
  public function login(Request $request, Response $response, Render $render)
  {
    if ($request->session()->get("user"))
      return $response->redirect("dashboard");

    return $render->setLayout("login")->withView("login");
  }
}
