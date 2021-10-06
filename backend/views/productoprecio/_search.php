<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model \app\models\search\ProductoprecioSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="productoprecio-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'producto_id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'type_user_idtp') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'precio') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'tipo_moneda') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'fecha_reg') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'orden') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton('Buscar ', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
