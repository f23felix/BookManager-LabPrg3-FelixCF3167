<?php
require_once __DIR__ . '/../../config/bootstrap.php'; require_once __DIR__ . '/../../models/Tienda.php';
$model = new Tienda($db); $errors = []; $data = ['id_tienda'=>'','nombre_tienda'=>'','direcc_tienda'=>'','ciudad'=>'','estado'=>'','pais'=>'','cod_postal'=>'','terminos'=>'Net 30'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    foreach ($data as $key => $_) $data[$key] = text_input($key, $key === 'nombre_tienda' || $key === 'direcc_tienda' ? 40 : ($key === 'terminos' ? 6 : 15));
    if ($data['id_tienda'] === '' || strlen($data['id_tienda']) > 4) $errors[] = 'El ID de tienda es obligatorio y admite hasta 4 caracteres.';
    if ($data['nombre_tienda'] === '') $errors[] = 'El nombre de la tienda es obligatorio.';
    if ($data['direcc_tienda'] === '' || $data['ciudad'] === '' || $data['estado'] === '' || $data['pais'] === '' || $data['cod_postal'] === '' || $data['terminos'] === '') $errors[] = 'Completa todos los campos.';
    if (!$errors) { try { $model->create($data); flash('success','La tienda se creó correctamente.'); redirect('index.php'); } catch (PDOException $e) { $errors[] = 'No se pudo guardar. Verifica que el ID no esté repetido.'; } }
}
$pageTitle='Nueva tienda'; $active='tiendas'; require __DIR__.'/../../includes/header.php';
?>
<div class="panel-card mt-0"><h2 class="panel-title">Datos de la tienda</h2><div class="panel-subtitle mb-4">Ingresa la información del punto de distribución.</div>
<?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="row g-3"><?php csrf_field(); ?>
<?php $fields=[['id_tienda','ID de tienda',4],['nombre_tienda','Nombre de tienda',40],['direcc_tienda','Dirección',40],['ciudad','Ciudad',15],['estado','Estado / provincia',2],['pais','País (código)',3],['cod_postal','Código postal',5],['terminos','Términos',6]]; foreach($fields as [$key,$label,$max]): ?><div class="col-md-6"><label class="form-label" for="<?= e($key) ?>"><?= e($label) ?> <span class="required">*</span></label><input class="form-control" id="<?= e($key) ?>" name="<?= e($key) ?>" maxlength="<?= $max ?>" value="<?= e($data[$key]) ?>" required></div><?php endforeach; ?>
<div class="col-12 d-flex gap-2 pt-2"><button class="btn btn-primary" type="submit"><i class="bi bi-check2 me-1"></i>Guardar tienda</button><a class="btn btn-light" href="index.php">Cancelar</a></div></form></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
