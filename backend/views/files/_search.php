<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\FilesSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="files-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'category') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'fileName') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'fileLabel') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'fileUrl') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'typeFile') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
