<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @v ar $model app\models\search\NotificacionesSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="notificaciones-search">

    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <!--<div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>-->

 <!--<div class='col-xs-12'>   <?= $form->field($model, 'orden') ?> </div>-->

 <div class='col-xs-12'>   <?= $form->field($model, 'titulo') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'descripcion') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'imagen') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'token') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'keytool') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'fecha') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
