<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\ProcesosSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="procesos-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'proceso_id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'route') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'descripcion') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'mostrar') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
