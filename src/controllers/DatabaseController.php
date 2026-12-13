<?php
require_once __DIR__ . "/../../core/fetch/Fetch.php";

class DatabaseController
{
  public function index(Request $request, Response $response, Render $render)
  {
    if (!$request->session()->get("user"))
      return $response->redirect($render->prefix());

    return $render->withView("dashboard/settings/database");
  }
}
