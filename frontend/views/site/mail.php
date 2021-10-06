<?php
use yii\bootstrap\ActiveForm;
$producto = \backend\models\Producto::findOne($model->producto_id);
?>
<!DOCTYPE html>
<html lang="<?= Yii::$app->language ?>">
<head>
    <meta charset="<?= Yii::$app->charset ?>">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>FORMULARIO DE REPORTE DE POSIBLES REACCIONES ADVERSAS</title>
</head>
<body>
<h1 style="color:#f0b402;"><center>FORMULARIO DE REPORTE DE POSIBLES REACCIONES ADVERSAS</center></h1>

<table border="0" cellspacing="10" cellpadding="15">
	<tr>
		<td>
			<h3 style="color:#f0b402;">INFORMACIÓN DEL PACIENTE :</h3>
			<b><?= $model->getAttributeLabel('nombres') ?>:</b>
			<p style="margin-top:0;"><?= $model->nombres ?></p>
			
			<b><?= $model->getAttributeLabel('apellidos') ?>:</b>
			<p style="margin-top:0;"><?= $model->apellidos ?></p>

			<b><?= $model->getAttributeLabel('genero') ?>:</b>
			<p style="margin-top:0;"><?= $model->getGeneros($model->genero) ?></p>

			<b><?= $model->getAttributeLabel('telefono') ?>:</b>
			<p style="margin-top:0;"><?= $model->telefono ?></p>

			<b><?= $model->getAttributeLabel('departamento') ?>:</b>
			<p style="margin-top:0;"><?= $model->getDepartamentos($model->departamento) ?></p>

				<h3 style="color:#f0b402;">INFORMACIÓN DEL NOTIFICADOR :</h3>
			<b><?= $model->getAttributeLabel('fuente') ?>:</b>
			<p style="margin-top:0;"><?= $model->getFuentes($model->fuente) ?></p>
			
				<h3 style="color:#f0b402;">DESCRIPCIÓN DE LA REACCIÓN ADVERSA :</h3>

			<b><?= $model->getAttributeLabel('descripcion') ?>:</b>
			<p style="margin-top:0;"><?= $model->descripcion ?></p>

			<b><?= $model->getAttributeLabel('dosis_uti') ?>:</b>
			<p style="margin-top:0;"><?= $model->dosis_uti ?></p>

			<b><?= $model->getAttributeLabel('fecha_reaccion_ad') ?>:</b>
			<p style="margin-top:0;"><?= $model->fecha_reaccion_ad ?></p>
		</td>
		<td valign="top">
			<h3 style="color:#f0b402;">INFORMACIÓN DEL PRODUCTO SOSPECHOSO :</h3>
		
			<b><?= $model->getAttributeLabel('nombre') ?>:</b>
			<p style="margin-top:0;"><?= $producto->nombre ?></p>
			
			<b><?= $model->getAttributeLabel('fecha_ini_tr') ?>:</b>
			<p style="margin-top:0;"><?= $model->fecha_ini_tr ?></p>

			<b><?= $model->getAttributeLabel('fecha_fin_tr') ?>:</b>
			<p style="margin-top:0;"><?= $model->fecha_fin_tr ?></p>

			<h3 style="color:#f0b402;">INFORMACIÓN COMPLEMENTARIA DEL PACIENTE:</h3>
			
			<b><?= $model->getAttributeLabel('fuma') ?>:</b>
			<p style="margin-top:0;"><?= $model->getFuma($model->fuma) ?></p>

			<b><?= $model->getAttributeLabel('bebe') ?>:</b>
			<p style="margin-top:0;"><?= $model->getBebidas($model->bebe) ?></p>
		
			<b><?= $model->getAttributeLabel('otras_enf') ?>:</b>
			<p style="margin-top:0;"><?= $model->otras_enf ?></p>
		</td>
	</tr>
</table>
</body>
</html>