<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\search\LugarSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lugar-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'idl') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'nombre_l') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'latitud') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'longitud') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'coords') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'tipolugar_id') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'lugar_id') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
