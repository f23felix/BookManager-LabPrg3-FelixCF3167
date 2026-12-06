<?php
require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';
$tiendas = new Tienda($db); $titulos = new Titulo($db);
$pageTitle = 'Inicio'; $active = 'inicio';
$recentTitles = array_slice($titulos->getAll(), 0, 5);
require __DIR__ . '/includes/header.php';
?>
<div class="welcome"><div class="eyebrow">PANEL DE CONTROL</div><h2>Bienvenido a BookManager</h2><p>Administra los títulos del catálogo y las tiendas desde un solo lugar.</p></div>
<div class="row g-3">
  <div class="col-md-6 col-xl-4"><div class="stat-card"><div><div class="stat-label">Títulos registrados</div><div class="stat-value"><?= $titulos->countAll() ?></div></div><span class="stat-icon icon-teal"><i class="bi bi-journal-bookmark"></i></span></div></div>
  <div class="col-md-6 col-xl-4"><div class="stat-card"><div><div class="stat-label">Tiendas registradas</div><div class="stat-value"><?= $tiendas->countAll() ?></div></div><span class="stat-icon icon-blue"><i class="bi bi-shop"></i></span></div></div>
  <div class="col-md-6 col-xl-4"><div class="stat-card"><div><div class="stat-label">Editoriales disponibles</div><div class="stat-value"><?= count($titulos->getPublishers()) ?></div></div><span class="stat-icon icon-amber"><i class="bi bi-buildings"></i></span></div></div>
</div>
<div class="panel-card"><div class="d-flex justify-content-between align-items-start"><div><h2 class="panel-title">Títulos recientes</h2><div class="panel-subtitle">Últimos títulos del catálogo</div></div><a class="btn btn-sm btn-outline-primary" href="views/titulos/index.php">Ver catálogo <i class="bi bi-arrow-right"></i></a></div>
<div class="table-responsive"><table class="table"><thead><tr><th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th><th>Precio</th></tr></thead><tbody>
<?php foreach ($recentTitles as $row): ?><tr><td><span class="badge badge-soft"><?= e($row['id_titulo']) ?></span></td><td class="fw-semibold"><?= e($row['titulo']) ?></td><td><?= e($row['tipo']) ?></td><td><?= e($row['nombre_pub'] ?? '—') ?></td><td><?= $row['precio'] !== null ? '$' . number_format((float)$row['precio'], 2) : '—' ?></td></tr><?php endforeach; ?>
<?php if (!$recentTitles): ?><tr><td colspan="5" class="empty-state">Aún no hay títulos registrados.</td></tr><?php endif; ?>
</tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>

