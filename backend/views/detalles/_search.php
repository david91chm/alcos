<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\Detalles */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="detalles-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'codigo') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'nombre') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'nombreWeb') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'claseId') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'docPdf') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'precio') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'estado') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'puntos') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'cantidad') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'lineaId') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'bitbolId') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'productosId') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'promocionId') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton(Yii::t('app', 'Buscar '), ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
