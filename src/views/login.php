<?php $this->assign("title", "Login"); ?>

<?php $this->start("main"); ?>

<div class="flex flex-col items-center justify-center p-4 h-screen">
  <h1 class="text-3xl font-bold text-pretty text-indigo-500 animate-fade-up animate-duration-300">Que bom te ver novamente!</h1>
  <p class="text-pretty text-sm mt-1 animate-fade-up text-white animate-duration-500">Preencha os campos para poder acessar o painel.</p>

  <form class="w-full animate-fade-up animate-duration-700 mt-4 max-w-lg" id="login-form">
    <div class="flex flex-col mt-8">
      <label for="username" class="block text-sm font-medium text-white mb-1">Usuário<span class="text-red-500">*</span></label>
      <input type="text" name="username" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
      <p class="text-red-500 text-xs mt-1" id="username-error"></p>
    </div>

    <div class="flex flex-col mt-3">
      <label for="password" class="block text-sm font-medium text-white mb-1">Senha<span class="text-red-500">*</span></label>
      <input type="password" name="password" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
      <p class="text-red-500 text-xs mt-1" id="password-error"></p>
    </div>

    <div class="mt-4">
      <button class="bg-indigo-500 w-full min-h-9 text-white rounded-md p-1 hover:bg-indigo-600 text-sm" type="submit">Entrar</button>
    </div>
  </form>
</div>

<?php $this->end("main"); ?>

<?php $this->start("scripts"); ?>
<script src="public/js/login.js" type="module"></script>
<?php $this->end("scripts"); ?>