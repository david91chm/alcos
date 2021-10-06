<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\ComentariosSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="comentarios-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'pregunta') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'respuesta') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'fecharegistro') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'user_idu') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'orden') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'comentarios_id') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'token') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'pushid') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'producto_id') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'medio') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
