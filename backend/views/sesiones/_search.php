<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\search\SesionesSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sesiones-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'iduser') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'horainicio') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'horacierre') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
