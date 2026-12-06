<?php
require_once __DIR__.'/../../config/bootstrap.php';require_once __DIR__.'/../../models/Titulo.php';
$model=new Titulo($db);$publishers=$model->getPublishers();$errors=[];$data=['id_titulo'=>'','titulo'=>'','tipo'=>'business','id_pub'=>'','precio'=>'','notas'=>'','fecha_pub'=>date('Y-m-d'),'contrato'=>'0'];
if($_SERVER['REQUEST_METHOD']==='POST'){
 verify_csrf(); foreach(['id_titulo'=>6,'titulo'=>60,'tipo'=>15,'id_pub'=>4,'notas'=>255,'contrato'=>1] as $key=>$max)$data[$key]=text_input($key,$max);
 $data['precio']=trim((string)($_POST['precio']??''));$data['fecha_pub']=trim((string)($_POST['fecha_pub']??''));
 if($data['id_titulo']===''||strlen($data['id_titulo'])>6)$errors[]='El ID es obligatorio y admite hasta 6 caracteres.';
 if($data['titulo']==='')$errors[]='El título es obligatorio.';if($data['tipo']==='')$errors[]='El tipo es obligatorio.';
 if(!in_array($data['id_pub'],array_column($publishers,'id_pub'),true))$errors[]='Selecciona una editorial válida.';
 if($data['precio']===''||!is_numeric($data['precio'])||(float)$data['precio']<0)$errors[]='El precio debe ser un número igual o mayor que cero.';
 if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$data['fecha_pub'])||!strtotime($data['fecha_pub']))$errors[]='Indica una fecha de publicación válida.';
 if(!in_array($data['contrato'],['0','1'],true))$data['contrato']='0';
 if(!$errors){$data['precio']=(float)$data['precio'];$data['fecha_pub'].=' 00:00:00';try{$model->create($data);flash('success','El título se agregó al catálogo.');redirect('index.php');}catch(PDOException $e){$errors[]='No se pudo guardar. Verifica que el ID no esté repetido y vuelve a intentarlo.';}}
}
$pageTitle='Nuevo título';$active='titulos';require __DIR__.'/../../includes/header.php';
?>
<div class="panel-card mt-0"><h2 class="panel-title">Datos del título</h2><div class="panel-subtitle mb-4">Los campos marcados con * son obligatorios.</div>
<?php if($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<form method="post" class="row g-3"><?php csrf_field(); ?>
<div class="col-md-6"><label class="form-label" for="id_titulo">ID del título <span class="required">*</span></label><input class="form-control text-uppercase" id="id_titulo" name="id_titulo" maxlength="6" value="<?= e($data['id_titulo']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="titulo">Título <span class="required">*</span></label><input class="form-control" id="titulo" name="titulo" maxlength="60" value="<?= e($data['titulo']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="tipo">Tipo <span class="required">*</span></label><input class="form-control" id="tipo" name="tipo" maxlength="15" value="<?= e($data['tipo']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="id_pub">Editorial <span class="required">*</span></label><select class="form-select" id="id_pub" name="id_pub" required><option value="">Selecciona una editorial</option><?php foreach($publishers as $pub): ?><option value="<?= e($pub['id_pub']) ?>" <?= $data['id_pub']===$pub['id_pub']?'selected':'' ?>><?= e($pub['nombre_pub']) ?> (<?= e($pub['id_pub']) ?>)</option><?php endforeach; ?></select></div>
<div class="col-md-6"><label class="form-label" for="precio">Precio <span class="required">*</span></label><input class="form-control" type="number" id="precio" name="precio" min="0" step="0.01" value="<?= e($data['precio']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="fecha_pub">Fecha de publicación <span class="required">*</span></label><input class="form-control" type="date" id="fecha_pub" name="fecha_pub" value="<?= e($data['fecha_pub']) ?>" required></div>
<div class="col-md-6"><label class="form-label" for="notas">Notas</label><textarea class="form-control" id="notas" name="notas" maxlength="255" rows="3"><?= e($data['notas']) ?></textarea></div>
<div class="col-md-6"><label class="form-label" for="contrato">Contrato</label><select class="form-select" id="contrato" name="contrato"><option value="0" <?= $data['contrato']==='0'?'selected':'' ?>>No</option><option value="1" <?= $data['contrato']==='1'?'selected':'' ?>>Sí</option></select><div class="detail-note mt-2">Campo de contrato definido en la tabla titulos.</div></div>
<div class="col-12 d-flex gap-2 pt-2"><button class="btn btn-primary" type="submit">Guardar título</button><a class="btn btn-light" href="index.php">Cancelar</a></div></form></div>
<?php require __DIR__.'/../../includes/footer.php'; ?>
