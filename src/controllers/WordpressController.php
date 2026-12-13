<?php
require_once __DIR__ . "/../../core/fetch/Fetch.php";

class WordpressController
{
  public function index(Request $request, Response $response, Render $render)
  {
    if (!$request->session()->get("user"))
      return $response->redirect($render->prefix());

    $sites = [];
    try {
      $dir = $_SERVER["DOCUMENT_ROOT"];
      $dirContent = scandir($dir);

      foreach ($dirContent as $item) {
        if ($item === "." || $item === "..")
          continue;

        $path = $dir . "/" . $item;

        if (is_dir($path . "/wp-admin") && is_dir($path . "/wp-includes")) {
          $versions = [];
          if (file_exists($path . "/wp-includes/version.php")) {
            include($path . "/wp-includes/version.php");
            $versions = [
              'wpVersion' => $wp_version,
              'requiredPhpVersion' => $required_php_version,
              'requiredMysqlVersion' => $required_mysql_version
            ];
          }

          $url = $_SERVER["REQUEST_SCHEME"] . "://" . $_SERVER["HTTP_HOST"] . "/" . $item;

          $sites[] = [
            "name" => $item,
            "url" => $url,
            "versions" => $versions,
          ];
        }
      }
    } catch (\Throwable $th) {
      $sites = [];
    }

    return $render->withView("dashboard/wordpress/index", [
      "sites" => $sites
    ]);
  }

  public function create(Request $request, Response $response, Render $render)
  {
    if (!$request->session()->get("user"))
      return $response->redirect($render->prefix());

    $wordpress = Fetch::get("https://api.wordpress.org/core/version-check/1.7/");

    return $render->withView("dashboard/wordpress/create", [
      "wordpress" => json_decode($wordpress)
    ]);
  }
}
