<?php
// Daftar menu dipakai bersama oleh navbar Bootstrap dan navbar Tailwind,
// jadi menu cukup diubah di satu tempat.
// $navBase = path relatif dari halaman pemanggil ke root project (default "..").
$navBase = $navBase ?? "..";

$navItems = [
    ["key" => "dashboard",  "label" => "Dashboard",        "href" => "$navBase/pages/dashboard.php"],
    ["key" => "biodata",    "label" => "Biodata",          "href" => "$navBase/pages/index.php"],
    ["key" => "layout",     "label" => "Layout Lab",       "href" => "$navBase/pages/layout.php"],
    ["key" => "data",       "label" => "Data Mahasiswa",   "href" => "$navBase/pages/data_mahasiswa.php"],
    ["key" => "form",       "label" => "Tambah Mahasiswa", "href" => "$navBase/pages/form_mahasiswa.php"],
    ["key" => "crud",       "label" => "CRUD Mahasiswa",   "href" => "$navBase/crud/index.php"],
    ["key" => "crud-media", "label" => "CRUD Media",       "href" => "$navBase/crud-media/index.php"],
    ["key" => "logout",     "label" => "Logout",           "href" => "$navBase/proses/logout.php"],
];
