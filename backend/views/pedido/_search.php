<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model backend\models\PedidorSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="pedido-search">
    <br>
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>
	
	<?= $form->field($model, 'codigo_transac', ['options' => ['class' => 'col-md-2']]) ?>
	
   	<?= $form->field($model, 'usuario_id', ['options' => ['class' => 'col-md-2']])->label('Cod. Cliente') ?>

   <?= $form->field($model, 'fini', ['options' => ['class' => 'col-md-2']])->label('F. Inicio') ?>
   <?= $form->field($model, 'ffin', ['options' => ['class' => 'col-md-2']])->label('F. Fin') ?>
   
   <?= $form->field($model, 'unidadnegocio', ['options' => ['class' => 'col-md-2']])->dropDownList($unOptionList, ['prompt'=>'']) ?>

   <?php // echo $form->field($model, 'para_fecha') ?>

   <?php $btn = Html::submitButton('<i class="fa fa-search"></i> ', ['class' => 'btn btn-primary', 'style'=>'float: right; position: absolute; right: 0; top: 25px;']); ?>

   <?php echo $form->field($model, 'estado', ['template'=>"{label}\n{input}".$btn, 'options' => ['class' => 'col-md-2']])->dropDownList($model->getStatus(), ['prompt'=>'', 'style'=>'width: 75%; margin-left:-8px']) ?>

   <?php // echo $form->field($model, 'zona_id') ?>

   <?php // echo $form->field($model, 'ciudad_id') ?>

   <?php // echo $form->field($model, 'direccion') ?>

   <?php // echo $form->field($model, 'direccion2') ?>

   <?php // echo $form->field($model, 'orden') ?>

   <?php // echo $form->field($model, 'medio') ?>

    <div  class='col-md-2'>
        <?php //Html::submitButton('<i class="fa fa-search"></i> ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
