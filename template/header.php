<?php defined("APP_RUN") || exit("Akses langsung tidak diizinkan."); ?>
<!-- template/header.php -->
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= Helper::e($pageTitle) ?> - Aplikasi Modular</title>

<link rel="icon" type="image/svg+xml"
      href="<?= Helper::e(Helper::asset("img/favicon.svg")) ?>">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="<?= Helper::e(Helper::asset("css/style.css")) ?>">
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<button class="btn m-2 d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#menu">&#9776; Menu</button>
<div id="menu" class="collapse d-md-block">
<?php include __DIR__ . "/sidebar.php"; ?>
</div>
<main>
<?php if ($flash = Helper::getFlash()): ?>
    <div class="alert alert-<?= Helper::e($flash["tipe"]) ?>"><?= Helper::e($flash["pesan"]) ?></div>
<?php endif; ?>