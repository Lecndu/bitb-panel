<?php $this->start("title"); ?>
Dashboard
<?php $this->end("title"); ?>

<?php $this->start("main"); ?>

<div class="grid grid-cols-12 gap-4">
  <div class="col-span-4 bg-gradient-to-br from-zinc-900 to-zinc-800 w-full p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-fade-down">
    <div class="flex gap-3 items-center mb-4">
      <div class="bg-indigo-500/20 p-3 rounded-lg">
        <i class="fas fa-microchip text-3xl text-indigo-500"></i>
      </div>
      <h1 class="text-2xl font-bold text-white">Processador</h1>
    </div>

    <div class="mt-4">
      <div class="flex justify-between items-center mb-2">
        <span class="text-zinc-400">Utilização</span>
        <span class="text-white font-semibold"><?= $cpu ?>%</span>
      </div>
      <div class="w-full bg-zinc-700/50 rounded-full h-2">
        <div class="bg-indigo-500 h-2 rounded-full" style="width: <?= $cpu ?>%;"></div>
      </div>
    </div>
  </div>

  <div class="col-span-4 bg-gradient-to-br from-zinc-900 to-zinc-800 w-full p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-fade-down animate-delay-400">
    <div class="flex items-center mb-4">
      <div class="bg-indigo-500/20 p-3 rounded-lg mr-3">
        <i class="fas fa-memory text-3xl text-indigo-500"></i>
      </div>

      <h1 class="text-2xl mr-1 font-bold text-white">Memória</h1>

      <div class="group relative bg-indigo-500/10 px-2 py-0.5 rounded-lg hover:bg-indigo-500/20 transition-all duration-300 cursor-help" title="Informações sobre o uso da memória">
        <i class="fas fa-info-circle text-center text-sm text-indigo-500"></i>

        <div class="group-hover:block hidden absolute top-10 min-w-40 bg-zinc-800/90 p-2 rounded-lg shadow-lg text-white text-sm" id="memory-info">
          <p>
            <span class="font-semibold">Total:</span> <?= $totalMem ?> MB
          <p>
            <span class="font-semibold">Utilizado:</span> <?= $usedMem ?> MB
          <p>
            <span class="font-semibold">Livre:</span> <?= $freeMem ?> MB
        </div>
      </div>
    </div>

    <div class="mt-4">
      <div class="flex justify-between items-center mb-2">
        <span class="text-zinc-400">Utilização</span>
        <span class="text-white font-semibold"><?= $memoryUsage ?>%</span>
      </div>
      <div class="w-full bg-zinc-700/50 rounded-full h-2">
        <div class="bg-indigo-500 h-2 rounded-full" style="width: <?= $memoryUsage ?>%;"></div>
      </div>
    </div>
  </div>

  <div class=" col-span-4 bg-gradient-to-br from-zinc-900 to-zinc-800 w-full p-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300 animate-fade-down animate-delay-600">
    <div class="flex gap-3 items-center mb-4">
      <div class="bg-indigo-500/20 p-3 rounded-lg">
        <i class="fas fa-wifi text-3xl text-indigo-500"></i>
      </div>
      <h1 class="text-2xl font-bold text-white">Banda Larga</h1>
    </div>

    <div class="mt-4">
      <div class="flex justify-between items-center mb-2">
        <span class="text-zinc-400">Utilização</span>
        <span class="text-white font-semibold">50%</span>
      </div>
      <div class="w-full bg-zinc-700/50 rounded-full h-2">
        <div class="bg-indigo-500 h-2 rounded-full w-[50%]"></div>
      </div>
    </div>
  </div>
</div>

<?php $this->end("main"); ?>

<?php $this->start("scripts"); ?>
<script src=" public/js/dashboard.js" type="module">
</script>
<?php $this->end("scripts"); ?>