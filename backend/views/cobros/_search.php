<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Cobros */
/* @var $form yii\widgets\ActiveForm */
//print $model->user_id;
?>

<div class="cobros-search">
    <br/>
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

	<?= $form->field($model, 'codigoTransac', ['options' => ['class' => 'col-md-2']]) ?>
 	<?= $form->field($model, 'user_id', ['options' => ['class' => 'col-md-2']])->label('Cod. Cliente') ?>
	<?= $form->field($model, 'fini', ['options' => ['class' => 'col-md-2']])->label('F. Inicio') ?>
  	<?= $form->field($model, 'ffin', ['options' => ['class' => 'col-md-2']])->label('F. Fin') ?>
	<?= $form->field($model, 'unidadnegocio', ['options' => ['class' => 'col-md-2']])->dropDownList($unOptionList, ['prompt'=>'']) ?>
	<?php $btn = Html::submitButton('<i class="fa fa-search"></i> ', ['class' => 'btn btn-primary', 'style'=>'float: right; position: absolute; right: 0; top: 25px;']); ?>

   <?php echo $form->field($model, 'estado', ['template'=>"{label}\n{input}".$btn, 'options' => ['class' => 'col-md-2']])->dropDownList($model->getStatus(), ['prompt'=>'', 'style'=>'width: 75%; margin-left:-8px']) ?>

  <?php // echo $form->field($model, 'saldoImporte') ?>

  <?php // echo $form->field($model, 'nroAutoriz') ?>

  <?php // echo $form->field($model, 'fechaPago') ?>

  <?php // echo $form->field($model, 'codigoPago') ?>

  <?php // echo $form->field($model, 'tipoTjt') ?>

  <?php // echo $form->field($model, 'nroTjt') ?>

  <?php // echo $form->field($model, 'codigoTransac') ?>

  <?php // echo $form->field($model, 'orden') ?>

  <?php // echo $form->field($model, 'user_id') ?>

    

    <?php ActiveForm::end(); ?>

</div>
</div>
