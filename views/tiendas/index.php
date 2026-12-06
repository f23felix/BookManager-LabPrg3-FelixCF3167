<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_once __DIR__ . '/../../models/Tienda.php';
$model = new Tienda($db); $rows = $model->getAll();
$pageTitle = 'Tiendas'; $active = 'tiendas';
require __DIR__ . '/../../includes/header.php';
?>
<div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3"><div><div class="panel-subtitle">Administra los puntos de distribución</div></div><a class="btn btn-primary" href="crear.php"><i class="bi bi-plus-lg me-1"></i> Nueva tienda</a></div>
<div class="panel-card mt-0"><div class="d-flex justify-content-between align-items-center"><div><h2 class="panel-title">Listado de tiendas</h2><div class="panel-subtitle"><?= count($rows) ?> registro(s)</div></div><input class="form-control form-control-sm search-box" type="search" placeholder="Buscar tienda…" data-table-search="tiendas-table"></div>
<div class="table-responsive"><table class="table" id="tiendas-table"><thead><tr><th>ID</th><th>Nombre</th><th>Ciudad</th><th>Estado</th><th>País</th><th>Dirección</th><th class="text-end">Acciones</th></tr></thead><tbody>
<?php foreach ($rows as $row): ?><tr><td><span class="badge badge-soft"><?= e($row['id_tienda']) ?></span></td><td class="fw-semibold"><?= e($row['nombre_tienda']) ?></td><td><?= e($row['ciudad']) ?></td><td><?= e($row['estado']) ?></td><td><?= e($row['pais']) ?></td><td><?= e($row['direcc_tienda']) ?></td><td class="actions text-end"><a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= rawurlencode($row['id_tienda']) ?>" aria-label="Editar"><i class="bi bi-pencil"></i></a> <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= rawurlencode($row['id_tienda']) ?>" aria-label="Eliminar"><i class="bi bi-trash"></i></a></td></tr><?php endforeach; ?>
<?php if (!$rows): ?><tr><td colspan="7" class="empty-state"><i class="bi bi-shop"></i>No hay tiendas registradas.</td></tr><?php endif; ?>
</tbody></table></div></div>
<script src="<?= e($baseUrl) ?>/assets/js/app.js"></script>
<?php require __DIR__ . '/../../includes/footer.php'; ?>
