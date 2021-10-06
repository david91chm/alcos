<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\BannerSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="banner-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'plugin_id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'titulo') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'imagen_path') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'descripcion') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'enlace') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'promocionId') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'orden') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
