<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Promocion*/
/* @var $form yii\widgets\ActiveForm */
?>

<div class="promocion-search">
    <br/>
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <?= $form->field($model, 'titulo', ['options' => ['class' => 'col-md-3']]) ?>

 <?= $form->field($model, 'tipoCondicion', ['options' => ['class' => 'col-md-2']])->dropDownList($model->getTipoCondicion(), ['prompt'=>'Todos']) ?>

<?= $form->field($model, 'estado', ['options' => ['class' => 'col-md-2', 'style'=>'padding-top: 25px;']])->checkbox() ?>

  <?php // echo $form->field($model, 'tipoCondicion') ?>

  <?php // echo $form->field($model, 'aplicativo') ?>

  <?php // echo $form->field($model, 'tipoValor') ?>

  <?php // echo $form->field($model, 'valorMin') ?>

  <?php // echo $form->field($model, 'valorMax') ?>

  <?php // echo $form->field($model, 'productosPromo') ?>

  <?php // echo $form->field($model, 'tipoPremio') ?>

  <?php // echo $form->field($model, 'ptjDnto') ?>

  <?php // echo $form->field($model, 'nombreProducto') ?>

  <?php // echo $form->field($model, 'banner') ?>

  <?php // echo $form->field($model, 'productoRegalo') ?>

  <?php // echo $form->field($model, 'cantidad') ?>

  <?php // echo $form->field($model, 'productoSeleccionados') ?>

  <?php // echo $form->field($model, 'orden') ?>

  <?php // echo $form->field($model, 'unidadNegocioId') ?>

    <div  class='col-md-2'>
    	<br>
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?> 
    </div>
    <div  class='col-md-2'>
    	<br>
        <?= Html::a('<i class="fas fa-file btn-estilo" title="Nuevo promocion"> Nuevo promocion</i>', ['create'], ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
