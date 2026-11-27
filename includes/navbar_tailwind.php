<?php
// Navbar TAILWIND (Modul 11D, Checkpoint 8): dirakit dari utility (flex, gap, padding, hover).
// Tailwind tidak punya JS bawaan, jadi tombol hamburger memakai JS kecil di bawah.
// Variabel opsional dari halaman: $navBase, $navActive.
require __DIR__ . "/nav_items.php";
$navActive = $navActive ?? "";
?>
<nav class="bg-slate-900 text-white">
  <div class="max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
    <a href="<?= $navBase; ?>/pages/dashboard.php" class="font-bold text-lg">Web Programming 1</a>

    <!-- Desktop: tampil mulai breakpoint lg (1024px) -->
    <div class="hidden lg:flex gap-5 text-sm">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= htmlspecialchars($item["href"]); ?>"
           class="hover:text-blue-300 <?= $item["key"] === $navActive ? "text-blue-300 font-semibold" : ""; ?>"><?= htmlspecialchars($item["label"]); ?></a>
      <?php endforeach; ?>
    </div>

    <!-- Mobile: tombol hamburger, disembunyikan mulai lg -->
    <button id="navToggle" type="button" aria-controls="navMobile" aria-expanded="false"
            aria-label="Toggle navigation"
            class="lg:hidden px-3 py-2 rounded-lg border border-slate-600 hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-300">
      &#9776;
    </button>
  </div>

  <div id="navMobile" class="hidden lg:hidden border-t border-slate-700">
    <div class="max-w-7xl mx-auto px-4 py-3 flex flex-col gap-3 text-sm">
      <?php foreach ($navItems as $item): ?>
        <a href="<?= htmlspecialchars($item["href"]); ?>"
           class="hover:text-blue-300 <?= $item["key"] === $navActive ? "text-blue-300 font-semibold" : ""; ?>"><?= htmlspecialchars($item["label"]); ?></a>
      <?php endforeach; ?>
    </div>
  </div>
</nav>
<script>
  (function () {
    var btn = document.getElementById("navToggle");
    var menu = document.getElementById("navMobile");
    if (!btn || !menu) return;
    btn.addEventListener("click", function () {
      var open = menu.classList.toggle("hidden") === false;
      btn.setAttribute("aria-expanded", open ? "true" : "false");
    });
  })();
</script>
