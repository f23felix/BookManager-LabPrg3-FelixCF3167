<?php
require_once __DIR__ . '/../../config/bootstrap.php'; require_once __DIR__ . '/../../models/Tienda.php';
$model=new Tienda($db);$id=trim((string)($_GET['id']??$_POST['id_tienda']??''));$row=$model->getById($id);
if(!$row){http_response_code(404);exit('Tienda no encontrada.');}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();try{$model->delete($id);flash('success','La tienda fue eliminada.');redirect('index.php');}catch(PDOException $e){flash('danger','No se pudo eliminar la tienda.');redirect('index.php');}}
$pageTitle='Eliminar tienda';$active='tiendas';require __DIR__.'/../../includes/header.php';
?>
<div class="panel-card mt-0" style="max-width:650px"><div class="stat-icon icon-amber mb-3"><i class="bi bi-exclamation-triangle"></i></div><h2 class="panel-title">¿Eliminar esta tienda?</h2><p class="text-secondary mt-2">Se eliminará <strong><?= e($row['nombre_tienda']) ?></strong> (ID <?= e($id) ?>). Esta acción no se puede deshacer.</p><form method="post" class="d-flex gap-2 mt-4"><?php csrf_field(); ?><input type="hidden" name="id_tienda" value="<?= e($id) ?>"><button class="btn btn-danger" type="submit">Sí, eliminar</button><a class="btn btn-light" href="index.php">Cancelar</a></form></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
