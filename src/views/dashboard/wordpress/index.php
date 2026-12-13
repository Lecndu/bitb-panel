<?php $this->assign("title", "Wordpress"); ?>

<?php $this->start("main"); ?>

<?php if (!isset($sites)): ?>
  <div class="flex flex-col items-center justify-center h-[calc(100vh-40px)]">
    <i class="fas fa-exclamation-circle text-indigo-500 text-9xl animate-wiggle-more animate-fill-backwards animate-duration-400 animate-infinite"></i>
    <h1 class="text-xl font-bold text-white mt-2">Não foi possível carregar as versões do Wordpress.</h1>
  </div>
<?php else: ?>
  <div class="animate-fade-down animate-duration-1000">
    <div class="flex justify-between items-center mb-4">
      <h1 class="text-white text-xl font-bold">Sites Encontrados <span class="text-indigo-500">(<?= count($sites) ?>)</span></h1>

      <a href="<?= $this->prefix(); ?>/wordpress/new" class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 py-1.5 rounded-lg transition-colors flex items-center gap-1.5">
        <i class="fas fa-plus"></i>
        Novo Site
      </a>
    </div>
  </div>

  <div class="flex flex-col gap-4">
    <?php foreach ($sites as $site): ?>
      <div class="bg-gradient-to-br from-zinc-900 to-zinc-800 w-full p-4 rounded-lg shadow-lg hover:shadow-xl transition-all duration-300 animate-delay-600 animate-fade-right">
        <div class="flex gap-2 items-center mb-3">
          <div class="bg-indigo-500/20 p-2 rounded-lg">
            <i class="fab fa-wordpress text-2xl text-indigo-500"></i>
          </div>
          <h1 class="text-sm font-bold text-white truncate"><?= $site["name"] ?></h1>

          <div class="ml-auto">
            <a href="<?= $site['url'] ?>" target="_blank" class="text-indigo-500 hover:text-indigo-400 transition-colors">
              <i class="fas fa-external-link-alt"></i>
            </a>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-4">
          <div class="flex items-center gap-2 bg-zinc-800/50 px-3 py-1.5 rounded-lg">
            <i class="fas fa-code-branch text-indigo-500"></i>
            <span class="text-zinc-400 text-sm">Versão:</span>
            <span class="text-white text-sm font-medium"><?= $site["versions"]["wpVersion"] ?></span>
          </div>

          <div class="flex items-center gap-2 bg-zinc-800/50 px-3 py-1.5 rounded-lg">
            <i class="fab fa-php text-indigo-500"></i>
            <span class="text-zinc-400 text-sm">PHP:</span>
            <span class="text-white text-sm font-medium"><?= $site["versions"]["requiredPhpVersion"] ?></span>
          </div>

          <div class="flex items-center gap-2 bg-zinc-800/50 px-3 py-1.5 rounded-lg">
            <i class="fas fa-database text-indigo-500"></i>
            <span class="text-zinc-400 text-sm">MySQL:</span>
            <span class="text-white text-sm font-medium"><?= $site["versions"]["requiredMysqlVersion"] ?></span>
          </div>

          <div class="flex items-center gap-2 ml-auto">
            <span class="text-zinc-400 text-sm">Status:</span>
            <span class="px-3 py-1 rounded-full text-xs font-medium bg-green-500/20 text-green-500 flex items-center gap-1.5">
              <i class="fas fa-circle text-[10px]"></i>
              Online
            </span>
          </div>
        </div>
      </div> <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php $this->end("main"); ?>

<?php $this->start("scripts"); ?>
<script src="public/js/pages/dashboard/wordpress.js" type="module"></script>
<?php $this->end("scripts"); ?>