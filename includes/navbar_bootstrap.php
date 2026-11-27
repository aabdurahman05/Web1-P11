<?php
// Navbar BOOTSTRAP (Modul 11C, Checkpoint 7): component navbar + collapse (butuh Bootstrap JS).
// Variabel opsional dari halaman: $navBase, $navActive.
require __DIR__ . "/nav_items.php";
$navActive = $navActive ?? "";
?>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom">
  <div class="container">
    <a class="navbar-brand fw-semibold" href="<?= $navBase; ?>/pages/dashboard.php">Web Programming 1</a>

    <button class="navbar-toggler" type="button"
            data-bs-toggle="collapse" data-bs-target="#mainNav"
            aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <?php foreach ($navItems as $item): ?>
          <li class="nav-item">
            <a class="nav-link<?= $item["key"] === $navActive ? " active" : ""; ?>"
               <?= $item["key"] === $navActive ? 'aria-current="page"' : ""; ?>
               href="<?= htmlspecialchars($item["href"]); ?>"><?= htmlspecialchars($item["label"]); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</nav>
