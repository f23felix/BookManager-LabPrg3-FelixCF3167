<?php
require_once __DIR__.'/../../config/bootstrap.php';require_once __DIR__.'/../../models/Titulo.php';
$model=new Titulo($db);$id=trim((string)($_GET['id']??''));$data=$model->getById($id);if(!$data){http_response_code(404);exit('Título no encontrado.');}$publishers=$model->getPublishers();$errors=[];$data['fecha_pub']=substr((string)$data['fecha_pub'],0,10);
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf();foreach(['titulo'=>60,'tipo'=>15,'id_pub'=>4,'notas'=>255,'contrato'=>1] as $key=>$max)$data[$key]=text_input($key,$max);$data['precio']=trim((string)($_POST['precio']??''));$data['fecha_pub']=trim((string)($_POST['fecha_pub']??''));
 if($data['titulo']==='')$errors[]='El título es obligatorio.';if($data['tipo']==='')$errors[]='El tipo es obligatorio.';if(!in_array($data['id_pub'],array_column($publishers,'id_pub'),true))$errors[]='Selecciona una editorial válida.';if($data['precio']===''||!is_numeric($data['precio'])||(float)$data['precio']<0)$errors[]='El precio debe ser un número igual o mayor que cero.';if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$data['fecha_pub'])||!strtotime($data['fecha_pub']))$errors[]='Indica una fecha de publicación válida.';if(!in_array($data['contrato'],['0','1'],true))$data['contrato']='0';
 if(!$errors){$data['precio']=(float)$data['precio'];$data['fecha_pub'].=' 00:00:00';try{$model->update($id,$data);flash('success','El título fue actualizado.');redirect('index.php');}catch(PDOException $e){$errors[]='No se pudo actualizar el título.';}}
}
$pageTitle='Editar título';$active='titulos';require __DIR__.'/../../includes/header.php';
?>
<div class="panel-card mt-0"><h2 class="panel-title">Editar <?= e($data['titulo']) ?></h2><div class="panel-subtitle mb-4">ID: <?= e($id) ?> · El identificador no se puede cambiar.</div>
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="row g-3"><?php csrf_field(); ?><div class="col-md-6"><label class="form-label">ID del título</label><input class="form-control" value="<?= e($id) ?>" disabled></div>
<div class="col-md-6"><label class="form-label" for="titulo">Título <span class="required">*</span></label><input class="form-control" id="titulo" name="titulo" maxlength="60" value="<?= e($data['titulo']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="tipo">Tipo <span class="required">*</span></label><input class="form-control" id="tipo" name="tipo" maxlength="15" value="<?= e($data['tipo']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="id_pub">Editorial <span class="required">*</span></label><select class="form-select" id="id_pub" name="id_pub" required><?php foreach($publishers as $pub): ?><option value="<?= e($pub['id_pub']) ?>" <?= $data['id_pub']===$pub['id_pub']?'selected':'' ?>><?= e($pub['nombre_pub']) ?> (<?= e($pub['id_pub']) ?>)</option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label" for="precio">Precio <span class="required">*</span></label><input class="form-control" type="number" id="precio" name="precio" min="0" step="0.01" value="<?= e($data['precio']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="fecha_pub">Fecha de publicación <span class="required">*</span></label><input class="form-control" type="date" id="fecha_pub" name="fecha_pub" value="<?= e($data['fecha_pub']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="notas">Notas</label><textarea class="form-control" id="notas" name="notas" maxlength="255" rows="3"><?= e($data['notas']) ?></textarea></div>
<div class="col-md-6"><label class="form-label" for="contrato">Contrato</label><select class="form-select" id="contrato" name="contrato"><option value="0" <?= $data['contrato']==='0'?'selected':'' ?>>No</option><option value="1" <?= $data['contrato']==='1'?'selected':'' ?>>Sí</option></select></div>
<div class="col-12 d-flex gap-2 pt-2"><button class="btn btn-primary" type="submit">Guardar cambios</button><a class="btn btn-light" href="index.php">Cancelar</a></div></form></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
