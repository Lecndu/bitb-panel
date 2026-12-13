<?php

class DashboardController
{
  public function index(Request $request, Response $response, Render $render)
  {
    if (!$request->session()->get("user"))
      return $response->redirect($render->prefix());

    $cpu = sys_getloadavg()[0];
    $cores = (int) shell_exec("nproc");
    $cpu = round(($cpu / $cores) * 100, 2);

    $memory = shell_exec('free -m');
    $memory = explode("\n", $memory);
    $memory_info = preg_split('/\s+/', $memory[1]);
    $totalMem = (int)$memory_info[1];
    $usedMem = (int)$memory_info[2];
    $freeMem = (int)$memory_info[3];
    $memoryUsage = round(($usedMem / $totalMem) * 100, 2);

    return $render->setLayout("default")->withView("dashboard/dashboard", [
      "cpu" => $cpu,
      "totalMem" => $totalMem,
      "usedMem" => $usedMem,
      "freeMem" => $freeMem,
      "memoryUsage" => $memoryUsage,
    ]);
  }
}
