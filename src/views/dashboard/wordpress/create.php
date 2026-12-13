<?php $this->assign("title", "Wordpress"); ?>

<?php $this->start("main"); ?>
<?php if (!isset($wordpress)) : ?>
  <div class="flex flex-col items-center justify-center h-[calc(100vh-40px)]">
    <i class="fas fa-exclamation-circle text-indigo-500 text-9xl animate-wiggle-more animate-fill-backwards animate-duration-400 animate-infinite"></i>
    <h1 class="text-xl font-bold text-white mt-2">Não foi possível carregar as versões do Wordpress.</h1>
  </div>
<?php endif; ?>

<?php if (isset($wordpress)) : ?>
  <h1 class="text-white">Tela temporária**</h1>

  <table class="w-full rounded-md overflow-hidden border border-zinc-800">
    <thead class="bg-indigo-600 text-white text-sm">
      <tr>
        <th class="p-2 text-left">Versão wordpress</th>
        <th class="p-2 text-left">Versão php</th>
        <th class="p-2 text-left">Versão mysql</th>
        <th class="p-2 text-center">Ações</th>
      </tr>
    </thead>
    <tbody class="bg-zinc-900 divide-y divide-zinc-800 text-sm text-white">
      <?php foreach ($wordpress->offers as $offer) : ?>
        <tr class="hover:bg-zinc-800 transition-colors">
          <td class="p-2"><?= $offer->version ?></td>
          <td class="p-2"><?= $offer->php_version ?></td>
          <td class="p-2"><?= $offer->mysql_version ?></td>
          <td class="p-2 text-center">
            <button id="btn-install" data-download="<?= $offer->packages->full ?>" class="bg-indigo-500 hover:bg-indigo-600 px-2 py-1 rounded-md text-white font-medium transition-colors inline-flex items-center gap-2">
              <i class="fas fa-download"></i>
              Instalar
            </button>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <!-- Modal -->
  <div id="modal-install-wordpress-overlay" class="hidden fixed inset-0 bg-black/50 bg-opacity-50 items-center justify-center flex animate-fade">
    <div id="modal-install-wordpress" class="hidden bg-zinc-900 rounded-lg p-6 w-full max-w-2xl border border-zinc-800 animate-jump-in animate-duration-500 animate-delay-500">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-bold text-white" id="title">Instalar Wordpress</h3>
        <button id="close-modal" class="text-gray-400 hover:text-white">
          <i class="fas fa-times"></i>
        </button>
      </div>

      <form id="wordpress-install-form" class="max-h-96 pr-2 overflow-y-auto">
        <div class="space-y-4">
          <div class="border-b border-zinc-800 pb-2 mb-4">
            <h4 class="text-white font-medium">Configurações do Wordpress</h4>
          </div>

          <input type="hidden" name="wordpress-download" id="wordpress-download" value="">

          <div>
            <label for="wordpress-name" class="block text-sm font-medium text-white mb-1">Nome do site<span class="text-red-500">*</span></label>
            <input type="text" name="wordpress-name" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>

          <div>
            <label for="wordpress-user" class="block text-sm font-medium text-white mb-1">Usuário admin<span class="text-red-500">*</span></label>
            <input type="text" name="wordpress-user" id="wordpress-user" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>

          <div>
            <label for="wordpress-password" class="block text-sm font-medium text-white mb-1">Senha admin<span class="text-red-500">*</span></label>
            <input type="password" name="wordpress-password" id="wordpress-password" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>

          <div class="border-b border-zinc-800 pb-2 mb-4 mt-8">
            <h4 class="text-white font-medium">Configurações do Banco de Dados</h4>
          </div>

          <div>
            <label for="database-host" class="block text-sm font-medium text-white mb-1">Host<span class="text-red-500">*</span></label>
            <input type="text" name="database-host" id="database-host" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>

          <div>
            <label for="database-user" class="block text-sm font-medium text-white mb-1">Usuário<span class="text-red-500">*</span></label>
            <input type="text" name="database-user" id="database-user" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>

          <div>
            <label for="database-db" class="block text-sm font-medium text-white mb-1">Banco de dados<span class="text-red-500">*</span></label>
            <input type="text" name="database-db" id="database-db" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>

          <div>
            <label for="database-password" class="block text-sm font-medium text-white mb-1">Senha<span class="text-red-500">*</span></label>
            <input type="password" name="database-password" id="database-password" class="w-full bg-zinc-800 border border-zinc-700 rounded-md p-2 text-white text-sm focus:outline-none focus:border-indigo-500" required>
          </div>
        </div>
        <div class="flex justify-end gap-2 mt-6">
          <button type="button" id="btn-close-modal" class="px-4 py-2 bg-zinc-800 text-white rounded-md hover:bg-zinc-700 transition-colors">Cancelar</button>
          <button type="submit" class="px-4 py-2 bg-indigo-500 min-w-24 text-white rounded-md hover:bg-indigo-600 transition-colors">Instalar</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php $this->end("main"); ?>

<?php $this->start("scripts"); ?>
<script src="<?= $this->prefix() ?>/public/js/pages/dashboard/wordpress.js" type="module"></script>
<?php $this->end("scripts"); ?>