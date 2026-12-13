<?php
class WordpressController
{
  public function install(Request $request, Response $response)
  {
    if (!$request->session()->get("user"))
      return $response->json(["message" => "Você não está logado"])->status(401);

    ini_set("max_execution_time", 0);

    try {
      $payload = $request->getBody();

      // Create the directory
      $dir = $this->createDirectory($payload["wordpress-name"]);

      // Download the wordpress in the directory
      $zipDir = $this->downloadWordpress($dir, $payload["wordpress-download"]);

      // Extract the zip
      $zip = new ZipArchive();

      if (!$zip->open($zipDir) === true)
        return $response->json([
          "message" => "Erro ao extrair o arquivo"
        ])->status(500);

      $zip->extractTo($dir);
      $zip->close();

      unlink($zipDir);

      // Move content from folder "WordPress" to the root directory
      $wordpressDir = $dir . "/wordpress";
      if (is_dir($wordpressDir)) {
        $files = array_diff(scandir($wordpressDir), ['.', '..']);

        foreach ($files as $file)
          rename($wordpressDir . "/" . $file, $dir . "/" . $file);

        rmdir($wordpressDir);
      }

      $this->setConfig($dir, $payload);

      return $response->json([
        "message" => "Wordpress instalado com sucesso"
      ])->status(200);
    } catch (Exception $e) {
      return $response->json([
        "message" => "Erro ao instalar o Wordpress"
      ])->status(500);
    }
  }

  private function setConfig($dir, $config): void
  {
    $configContent = file_get_contents($dir . "/wp-config-sample.php");
    $configContent = str_replace("database_name_here", $config["database-db"], $configContent);
    $configContent = str_replace("username_here", $config["database-user"], $configContent);
    $configContent = str_replace("password_here", $config["database-password"], $configContent);
    $configContent = str_replace("localhost", $config["database-host"], $configContent);

    while (strpos($configContent, "put your unique phrase here") !== false)
      $configContent = str_replace("put your unique phrase here", bin2hex(random_bytes(32)), $configContent);

    file_put_contents($dir . "/wp-config.php", $configContent);
  }

  private function downloadWordpress($dir, $url): bool|string
  {
    $download = file_get_contents($url);
    $zipDir = $dir . "/wordpress.zip";
    file_put_contents($zipDir, $download);

    return $zipDir;
  }

  private function createDirectory($folderName): bool|string
  {
    $dir = $_SERVER["DOCUMENT_ROOT"];
    $dir .= "/" . $folderName;

    if (file_exists($dir)) {
      $counter = 1;
      while (file_exists($dir . '-' . $counter))
        $counter++;

      $dir .= '-' . $counter;
    }

    if (!mkdir($dir, 0775, true))
      return false;

    return $dir;
  }
}
