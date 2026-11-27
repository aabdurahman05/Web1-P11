<?php
// CRUD Media - daftar data, UI versi TAILWIND CSS (Modul 11D, Transfer Challenge).
// Logic PHP sama dengan index.php; yang berubah hanya lapisan tampilan.
require_once __DIR__ . "/../config/auth.php";
require_once __DIR__ . "/../config/media_list.php";

$navBase   = "..";
$navActive = "crud-media";
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CRUD Media (Tailwind)</title>

  <!-- Tailwind Play CDN: hanya untuk belajar/development. Production memakai build step. -->
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="min-h-screen flex flex-col bg-slate-100 text-slate-900">

<?php require __DIR__ . "/../includes/navbar_tailwind.php"; ?>

<main class="max-w-7xl w-full mx-auto px-4 py-8 flex-1">

  <!-- Header: flex items-center justify-between gap-4 -->
  <div class="flex items-center justify-between gap-4 mb-4">
    <div>
      <h1 class="text-3xl font-bold">CRUD Media</h1>
      <p class="mt-2 text-slate-500">Kelola data mahasiswa beserta foto, audio, dan dokumen.</p>
    </div>
    <a href="tambah.php"
       class="px-4 py-2 bg-blue-600 text-white rounded-lg font-semibold whitespace-nowrap hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-300">
      + Tambah Data Media
    </a>
  </div>

  <!-- Pembanding antar versi UI (alat bantu belajar) -->
  <p class="text-sm text-slate-500 mb-8">
    Versi UI:
    <a href="index.php" class="text-blue-600 hover:text-blue-800">Asli (CSS native)</a> |
    <a href="index_bootstrap.php" class="text-blue-600 hover:text-blue-800">Bootstrap</a> |
    <strong>Tailwind</strong>
  </p>

  <!-- Summary cards: grid-cols-2 default (HP), lg:grid-cols-4 mulai 1024px (mobile-first) -->
  <section class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <?php
    $cards = [
        "Total Data" => $stats["total"],
        "Punya Foto" => $stats["foto"],
        "Punya Audio" => $stats["audio"],
        "Punya Dokumen" => $stats["dokumen"],
    ];
    foreach ($cards as $label => $value): ?>
      <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 transition-transform hover:-translate-y-0.5">
        <p class="text-sm text-slate-500"><?= htmlspecialchars($label); ?></p>
        <p class="mt-2 text-3xl font-bold"><?= (int) $value; ?></p>
      </div>
    <?php endforeach; ?>
  </section>

  <!-- Tabel -->
  <section>
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between mb-4">
      <h2 class="text-xl font-bold">
        Daftar Mahasiswa
        <span class="ml-2 px-2 py-0.5 text-xs font-semibold rounded-full bg-slate-200 text-slate-700 align-middle"><?= (int) $stats["total"]; ?></span>
      </h2>
      <input type="search" id="searchMedia" placeholder="Cari NIM, nama, prodi, email..."
             class="w-full md:w-72 rounded-lg border border-slate-300 bg-white px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200 focus:border-blue-500">
    </div>

    <?php if (empty($rows)): ?>
      <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-blue-800">
        Belum ada data. Klik <strong>+ Tambah Data Media</strong> untuk mulai.
      </div>
    <?php else: ?>
      <!-- overflow-x-auto = tabel bisa digeser horizontal di layar kecil -->
      <div class="overflow-x-auto bg-white rounded-xl shadow-sm border border-slate-200">
        <table class="w-full text-left text-sm" id="mediaTable">
          <thead class="bg-slate-100 text-slate-600">
            <tr>
              <?php foreach (["No", "Foto", "NIM", "Nama", "Program Studi", "Email", "Audio", "Dokumen", "Action"] as $th): ?>
                <th class="px-4 py-3 whitespace-nowrap"><?= $th; ?></th>
              <?php endforeach; ?>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $i => $row): ?>
              <tr class="border-t border-slate-200 hover:bg-slate-50">
                <td class="px-4 py-3"><?= $i + 1; ?></td>
                <td class="px-4 py-3">
                  <?php if (!empty($row["foto"])): ?>
                    <img class="size-16 rounded-lg object-cover"
                         src="../uploads/images/<?= htmlspecialchars($row["foto"]); ?>"
                         alt="Foto <?= htmlspecialchars($row["nama"]); ?>">
                  <?php else: ?>-<?php endif; ?>
                </td>
                <td class="px-4 py-3"><?= htmlspecialchars($row["nim"]); ?></td>
                <td class="px-4 py-3 font-medium"><?= htmlspecialchars($row["nama"]); ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($row["program_studi"]); ?></td>
                <td class="px-4 py-3"><?= htmlspecialchars($row["email"]); ?></td>
                <td class="px-4 py-3">
                  <?php if (!empty($row["audio"])): ?>
                    <audio controls preload="none" class="w-52">
                      <source src="../uploads/audio/<?= htmlspecialchars($row["audio"]); ?>">
                    </audio>
                  <?php else: ?>-<?php endif; ?>
                </td>
                <td class="px-4 py-3">
                  <?php if (!empty($row["dokumen"])): ?>
                    <a class="text-blue-600 hover:text-blue-800 hover:underline"
                       href="../uploads/documents/<?= htmlspecialchars($row["dokumen"]); ?>"
                       target="_blank" rel="noopener">Buka PDF</a>
                  <?php else: ?>-<?php endif; ?>
                </td>
                <td class="px-4 py-3">
                  <div class="flex items-center gap-2">
                    <a href="edit.php?id=<?= (int) $row["id"]; ?>"
                       class="px-3 py-1.5 rounded-lg border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-blue-300">Edit</a>
                    <!-- class media-delete-form dipertahankan: dipakai media.js untuk confirm() -->
                    <form action="../proses/crud-media/hapus.php" method="POST" class="media-delete-form">
                      <input type="hidden" name="id" value="<?= (int) $row["id"]; ?>">
                      <button type="submit"
                              class="px-3 py-1.5 rounded-lg border border-red-600 text-red-600 hover:bg-red-600 hover:text-white focus:outline-none focus:ring-2 focus:ring-red-300">Hapus</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<footer class="border-t border-slate-200 py-4 text-center text-sm text-slate-500">
  Web Programming 1 - Horizon University Indonesia
</footer>

<script src="../assets/js/media.js"></script>
</body>
</html>
