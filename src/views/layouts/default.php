<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $_ENV["APP_NAME"] . "|" . $this->section("title") ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="<?= $this->prefix(); ?>/public/css/output.css">
</head>

<body class="h-screen bg-zinc-950 ">
  <nav class="w-64 h-screen bg-zinc-900 text-white flex flex-col fixed p-4">
    <h1 class="text-4xl text-center font-bold tracking-wide"><span class="text-indigo-500">Bit</span>B</h1>

    <ul class="mt-5 flex flex-col gap-1">
      <li>
        <a href="<?= $this->prefix(); ?>/dashboard" class="flex items-center gap-2 py-2 px-4 rounded-md hover:bg-zinc-800">
          <i class="fa-solid fa-house"></i>
          Dashboard
        </a>
      </li>

      <li>
        <a href="<?= $this->prefix(); ?>/wordpress" class="flex items-center gap-2 py-2 px-4 rounded-md hover:bg-zinc-800">
          <i class="fa-brands fa-wordpress"></i>
          Wordpress
        </a>
      </li>

      <li>
        <a href="<?= $this->prefix(); ?>/database" class="flex items-center gap-2 py-2 px-4 rounded-md hover:bg-zinc-800">
          <i class="fa-solid fa-database"></i>
          Banco de dados
        </a>
      </li>

      <li class="group">
        <span class="flex items-center gap-2 py-2 px-4 rounded-md hover:bg-zinc-800">
          <i class="fa-solid fa-gear"></i>
          Configurações
        </span>

        <ul class="!ml-4 flex flex-col gap-1 hidden group-hover:block text-sm">
          <li>
            <a href="<?= $this->prefix(); ?>/settings/database" class="flex items-center gap-2 py-2 px-4 rounded-md hover:bg-zinc-800">
              <i class="fa-solid fa-database"></i>
              Banco de dados
            </a>
          </li>
        </ul>
      </li>
    </ul>

    <div class="mt-auto">
      <div class="flex flex-col gap-1 p-2 bg-zinc-800 rounded-md border-l-indigo-500 border-l-2">
        <div class="flex items-center justify-between gap-2">
          <div>
            <p class="font-medium"><?= substr($this->session()->get("user"), 0, 15) ?></p>
          </div>

          <a href="<?= $this->prefix(); ?>/api/auth/logout" class="flex items-center gap-2 rounded-md text-red-500">
            <i class="fa-solid fa-right-from-bracket"></i>
            Sair
          </a>
        </div>
      </div>
    </div>
  </nav>

  <div class="ml-64 p-4">
    <?= $this->section("main"); ?>
  </div>

  <?= $this->section("scripts"); ?>
</body>

</html>