<?php
require_once __DIR__.'/../../config/bootstrap.php';require_once __DIR__.'/../../models/Titulo.php';
$model=new Titulo($db);$rows=$model->getAll();$pageTitle='Títulos';$active='titulos';require __DIR__.'/../../includes/header.php';
?>
<div class="d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3"><div class="panel-subtitle">Gestiona el catálogo de libros y sus editoriales</div><a class="btn btn-primary" href="crear.php"><i class="bi bi-plus-lg me-1"></i> Nuevo título</a></div>
<div class="panel-card mt-0"><div class="d-flex justify-content-between align-items-center"><div><h2 class="panel-title">Catálogo de títulos</h2><div class="panel-subtitle"><?= count($rows) ?> registro(s)</div></div><input class="form-control form-control-sm search-box" type="search" placeholder="Buscar título…" data-table-search="titulos-table"></div>
<div class="table-responsive"><table class="table" id="titulos-table"><thead><tr><th>ID</th><th>Título</th><th>Tipo</th><th>Editorial</th><th>Fecha</th><th>Precio</th><th class="text-end">Acciones</th></tr></thead><tbody>
<?php foreach($rows as $row): ?><tr><td><span class="badge badge-soft"><?= e($row['id_titulo']) ?></span></td><td class="fw-semibold"><?= e($row['titulo']) ?></td><td><?= e($row['tipo']) ?></td><td><?= e($row['nombre_pub']??$row['id_pub']) ?></td><td><?= e(substr((string)$row['fecha_pub'],0,10)) ?></td><td><?= $row['precio']!==null?'$'.number_format((float)$row['precio'],2):'—' ?></td><td class="actions text-end"><a class="btn btn-sm btn-outline-primary" href="editar.php?id=<?= rawurlencode($row['id_titulo']) ?>" aria-label="Editar"><i class="bi bi-pencil"></i></a> <a class="btn btn-sm btn-outline-danger" href="eliminar.php?id=<?= rawurlencode($row['id_titulo']) ?>" aria-label="Eliminar"><i class="bi bi-trash"></i></a></td></tr><?php endforeach; ?>
<?php if(!$rows): ?><tr><td colspan="7" class="empty-state"><i class="bi bi-journal-bookmark"></i>No hay títulos registrados.</td></tr><?php endif; ?>
</tbody></table></div></div><script src="<?= e($baseUrl) ?>/assets/js/app.js"></script>
<?php require __DIR__.'/../../includes/footer.php'; ?>
