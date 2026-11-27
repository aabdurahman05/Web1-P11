<?php
// Mengambil data daftar media + statistik ringkas.
// Dipakai halaman versi Bootstrap dan Tailwind agar query tidak ditulis dua kali.
require_once __DIR__ . "/koneksi.php";

$result = $conn->query(
    "SELECT id, nim, nama, program_studi, email, foto, audio, dokumen
     FROM mahasiswa
     ORDER BY id DESC"
);
if (!$result) {
    die("Query gagal: " . htmlspecialchars($conn->error));
}

$rows  = [];
$stats = ["total" => 0, "foto" => 0, "audio" => 0, "dokumen" => 0];
while ($r = $result->fetch_assoc()) {
    $rows[] = $r;
    $stats["total"]++;
    foreach (["foto", "audio", "dokumen"] as $k) {
        if (!empty($r[$k])) {
            $stats[$k]++;
        }
    }
}
