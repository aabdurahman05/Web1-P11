<?php
// CRUD Media - daftar data, UI versi BOOTSTRAP 5.3 (Modul 11C, Transfer Challenge).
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
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD Media (Bootstrap)</title>

  <!-- 1) Bootstrap CSS lewat CDN, 2) custom.css SETELAH Bootstrap agar bisa menimpa -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="d-flex flex-column min-vh-100">

<?php require __DIR__ . "/../includes/navbar_bootstrap.php"; ?>

<main class="container py-4 flex-grow-1">

  <!-- Header: d-flex = display:flex; justify-content-between = space-between -->
  <div class="d-flex justify-content-between align-items-center gap-3 mb-4">
    <div>
      <h1 class="h3 mb-1">CRUD Media</h1>
      <p class="text-body-secondary mb-0">Kelola data mahasiswa beserta foto, audio, dan dokumen.</p>
    </div>
    <a class="btn btn-primary" href="tambah.php">+ Tambah Data Media</a>
  </div>

  <!-- Pembanding antar versi UI (alat bantu belajar) -->
  <p class="small text-body-secondary mb-4">
    Versi UI:
    <a href="index.php">Asli (CSS native)</a> |
    <strong>Bootstrap</strong> |
    <a href="index_tailwind.php">Tailwind</a>
  </p>

  <!-- Summary cards: container > row > col. col-6 (HP: 2 per baris), col-lg-3 (desktop: 4 per baris) -->
  <section class="mb-4">
    <div class="row g-3">
      <?php
      $cards = [
          "Total Data" => $stats["total"],
          "Punya Foto" => $stats["foto"],
          "Punya Audio" => $stats["audio"],
          "Punya Dokumen" => $stats["dokumen"],
      ];
      foreach ($cards as $label => $value): ?>
        <div class="col-6 col-lg-3">
          <div class="card shadow-sm h-100 stat-card">
            <div class="card-body">
              <p class="text-body-secondary mb-1"><?= htmlspecialchars($label); ?></p>
              <p class="display-6 fw-semibold mb-0"><?= (int) $value; ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Tabel -->
  <section>
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
      <h2 class="h5 mb-0">Daftar Mahasiswa <span class="badge text-bg-secondary"><?= (int) $stats["total"]; ?></span></h2>
      <input type="search" id="searchMedia" class="form-control w-auto"
             placeholder="Cari NIM, nama, prodi, email...">
    </div>

    <?php if (empty($rows)): ?>
      <div class="alert alert-info" role="alert">Belum ada data. Klik <strong>+ Tambah Data Media</strong> untuk mulai.</div>
    <?php else: ?>
      <!-- table-responsive = scroll horizontal di layar kecil -->
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle" id="mediaTable">
          <thead>
            <tr>
              <th>No</th><th>Foto</th><th>NIM</th><th>Nama</th><th>Program Studi</th>
              <th>Email</th><th>Audio</th><th>Dokumen</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $i => $row): ?>
              <tr>
                <td><?= $i + 1; ?></td>
                <td>
                  <?php if (!empty($row["foto"])): ?>
                    <img class="table-photo rounded"
                         src="../uploads/images/<?= htmlspecialchars($row["foto"]); ?>"
                         alt="Foto <?= htmlspecialchars($row["nama"]); ?>">
                  <?php else: ?>-<?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row["nim"]); ?></td>
                <td class="fw-medium"><?= htmlspecialchars($row["nama"]); ?></td>
                <td><?= htmlspecialchars($row["program_studi"]); ?></td>
                <td><?= htmlspecialchars($row["email"]); ?></td>
                <td>
                  <?php if (!empty($row["audio"])): ?>
                    <audio controls preload="none" class="table-audio">
                      <source src="../uploads/audio/<?= htmlspecialchars($row["audio"]); ?>">
                    </audio>
                  <?php else: ?>-<?php endif; ?>
                </td>
                <td>
                  <?php if (!empty($row["dokumen"])): ?>
                    <a href="../uploads/documents/<?= htmlspecialchars($row["dokumen"]); ?>"
                       target="_blank" rel="noopener">Buka PDF</a>
                  <?php else: ?>-<?php endif; ?>
                </td>
                <td>
                  <div class="d-flex gap-2">
                    <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?= (int) $row["id"]; ?>">Edit</a>
                    <!-- class media-delete-form dipertahankan: dipakai media.js untuk confirm() -->
                    <form action="../proses/crud-media/hapus.php" method="POST" class="media-delete-form">
                      <input type="hidden" name="id" value="<?= (int) $row["id"]; ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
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

<footer class="border-top py-3 text-center text-body-secondary small">
  Web Programming 1 - Horizon University Indonesia
</footer>

<!-- Bootstrap JS Bundle: dibutuhkan navbar collapse (dan modal/dropdown bila dipakai) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/media.js"></script>
</body>
</html>
