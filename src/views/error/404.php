<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $_ENV["APP_NAME"] . "| Ops, algo deu errado" ?></title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="<?= Router::getPrefix() ?>/public/css/output.css">
</head>

<body class="h-screen bg-zinc-950">
  <a onclick="history.back()" class="px-4 py-2 absolute m-5 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 transition-colors">Voltar</a>

  <div class="flex flex-col items-center justify-center h-[calc(100vh-40px)]">
    <i class="fas fa-exclamation-circle text-indigo-500 text-9xl animate-wiggle-more animate-fill-backwards animate-duration-400 animate-infinite"></i>
    <h1 class="text-xl font-bold text-white mt-2">Página não disponível.</h1>
  </div>
</body>

</html>