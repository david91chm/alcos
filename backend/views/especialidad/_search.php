<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\search\EspecialidadSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="especialidad-search">
    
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

 <div class='col-xs-12'>   <?= $form->field($model, 'especialidad') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'descripcion') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'orden') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
