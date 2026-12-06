<?php
$pageTitle = $pageTitle ?? 'BookManager';
$active = $active ?? '';
$flashMessage = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle) ?> · BookManager</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e($baseUrl ?? '') ?>/assets/css/app.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
  <aside class="sidebar">
    <a class="brand" href="<?= e($baseUrl ?? '') ?>/index.php"><span class="brand-mark"><i class="bi bi-book-half"></i></span><span>BookManager<small>LIBRERYONLY ADMIN</small></span></a>
    <div class="nav-label">MENÚ PRINCIPAL</div>
    <a class="side-link <?= $active === 'inicio' ? 'active' : '' ?>" href="<?= e($baseUrl ?? '') ?>/index.php"><i class="bi bi-grid-1x2"></i> Inicio</a>
    <a class="side-link <?= $active === 'tiendas' ? 'active' : '' ?>" href="<?= e($baseUrl ?? '') ?>/views/tiendas/index.php"><i class="bi bi-shop"></i> Tiendas</a>
    <a class="side-link <?= $active === 'titulos' ? 'active' : '' ?>" href="<?= e($baseUrl ?? '') ?>/views/titulos/index.php"><i class="bi bi-journal-bookmark"></i> Títulos</a>
    <!-- <div class="sidebar-note"><i class="bi bi-database-check"></i><span>Conectado a<br><strong>dblibreria</strong></span></div> -->
  </aside>
  <main class="main-area">
    <header class="topbar"><div><span class="eyebrow">SISTEMA DE GESTIÓN</span><h1><?= e($pageTitle) ?></h1></div><div class="user-badge"><span class="avatar">BM</span><span>Administrador<small>Panel local</small></span></div></header>
    <section class="content-area">
      <?php if ($flashMessage): ?><div class="alert alert-<?= e($flashMessage['type']) ?> alert-dismissible fade show" role="alert"><?= e($flashMessage['message']) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div><?php endif; ?>
