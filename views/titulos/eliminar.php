<?php
require_once __DIR__.'/../../config/bootstrap.php';require_once __DIR__.'/../../models/Titulo.php';
$model=new Titulo($db);$id=trim((string)($_GET['id']??$_POST['id_titulo']??''));$row=$model->getById($id);if(!$row){http_response_code(404);exit('Título no encontrado.');}
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();try{$model->delete($id);flash('success','El título fue eliminado.');redirect('index.php');}catch(PDOException $e){flash('danger','No se pudo eliminar el título.');redirect('index.php');}}
$pageTitle='Eliminar título';$active='titulos';require __DIR__.'/../../includes/header.php';
?>
<div class="panel-card mt-0" style="max-width:650px"><div class="stat-icon icon-amber mb-3"><i class="bi bi-exclamation-triangle"></i></div><h2 class="panel-title">¿Eliminar este título?</h2><p class="text-secondary mt-2">Se eliminará <strong><?= e($row['titulo']) ?></strong> (ID <?= e($id) ?>). Esta acción no se puede deshacer.</p><form method="post" class="d-flex gap-2 mt-4"><?php csrf_field(); ?><input type="hidden" name="id_titulo" value="<?= e($id) ?>"><button class="btn btn-danger" type="submit">Sí, eliminar</button><a class="btn btn-light" href="index.php">Cancelar</a></form></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
