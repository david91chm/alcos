<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\search\CorreosSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="correos-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'emisor') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'receptor') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'contenido') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'orden') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'fecha') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'idemisor') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
