<?php
defined("APP_RUN") || exit("Akses langsung tidak diizinkan.");

// Praktikum 13: daftar artikel dimuat lewat Fetch API
$login  = Auth::check() && (Auth::user()["role"] ?? "") === "admin";   // tombol aksi hanya untuk admin
$apiUrl = Helper::base() . "/api/artikel-list.php";
?>
<h2>Daftar Artikel</h2>
<?php if ($login): ?>
<p><a class="btn" href="<?= Helper::e(Helper::url("artikel/tambah")) ?>">Tambah Artikel</a></p>
<?php endif; ?>

<section id="artikel-list-app" class="container"
         data-api="<?= Helper::e($apiUrl) ?>"
         data-login="<?= $login ? "1" : "0" ?>"
         data-ubah="<?= Helper::e(Helper::url("artikel/ubah")) ?>"
         data-hapus="<?= Helper::e(Helper::url("artikel/hapus")) ?>"
         data-csrf="<?= Helper::e(Helper::csrfToken()) ?>">

    <label for="keyword">Cari artikel</label>
    <input type="search" id="keyword" placeholder="Ketik judul artikel..." autocomplete="off">

    <p id="status" aria-live="polite"></p>
    <div id="article-list"></div>
    <nav id="pagination" class="pagination" aria-label="Navigasi halaman"></nav>
    <noscript><p>Halaman ini membutuhkan JavaScript untuk menampilkan daftar artikel.</p></noscript>
</section>

<script src="<?= Helper::e(Helper::asset("js/artikel-list.js")) ?>" defer></script>