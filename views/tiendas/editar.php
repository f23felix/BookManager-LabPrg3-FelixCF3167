<?php
require_once __DIR__ . '/../../config/bootstrap.php'; require_once __DIR__ . '/../../models/Tienda.php';
$model = new Tienda($db); $id = trim((string)($_GET['id'] ?? '')); $data = $model->getById($id);
if (!$data) { http_response_code(404); exit('Tienda no encontrada.'); }
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf();
    foreach (['nombre_tienda'=>40,'direcc_tienda'=>40,'ciudad'=>15,'estado'=>2,'pais'=>3,'cod_postal'=>5,'terminos'=>6] as $key=>$max) $data[$key]=text_input($key,$max);
    if ($data['nombre_tienda']==='') $errors[]='El nombre de la tienda es obligatorio.';
    foreach (['direcc_tienda','ciudad','estado','pais','cod_postal','terminos'] as $key) if ($data[$key]==='') $errors[]='Completa todos los campos.';
    if (!$errors) { try { $model->update($id,$data); flash('success','Los datos de la tienda se actualizaron.'); redirect('index.php'); } catch(PDOException $e) { $errors[]='No se pudo actualizar la tienda.'; } }
}
$pageTitle='Editar tienda';$active='tiendas';require __DIR__.'/../../includes/header.php';
?>
<div class="panel-card mt-0"><h2 class="panel-title">Editar <?= e($data['nombre_tienda']) ?></h2><div class="panel-subtitle mb-4">ID: <?= e($id) ?> · El identificador no se puede cambiar.</div>
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="row g-3"><?php csrf_field(); ?>
<div class="col-md-6"><label class="form-label">ID de tienda</label><input class="form-control" value="<?= e($id) ?>" disabled></div>
<?php $fields=[['nombre_tienda','Nombre de tienda',40],['direcc_tienda','Dirección',40],['ciudad','Ciudad',15],['estado','Estado / provincia',2],['pais','País (código)',3],['cod_postal','Código postal',5],['terminos','Términos',6]]; foreach($fields as [$key,$label,$max]): ?><div class="col-md-6"><label class="form-label" for="<?= e($key) ?>"><?= e($label) ?> <span class="required">*</span></label><input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" maxlength="<?= $max ?>" value="<?= e($data[$key]) ?>" required></div><?php endforeach; ?>
<div class="col-12 d-flex gap-2 pt-2"><button class="btn btn-primary" type="submit">Guardar cambios</button><a class="btn btn-light" href="index.php">Cancelar</a></div></form></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
