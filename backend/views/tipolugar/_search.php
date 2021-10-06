<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\search\TipolugarSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tipolugar-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'idtl') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'tipolugar') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'descrip_l') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'orden') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
