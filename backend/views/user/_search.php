<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\UserSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="user-search">
    
    <div class="row">
    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
        'options' => [
            'data-pjax' => 1
        ],
    ]); ?>

 <div class='col-xs-12'>   <?= $form->field($model, 'id') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'username') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'auth_key') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'password_hash') ?> </div>

 <div class='col-xs-12'>   <?= $form->field($model, 'password_reset_token') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'email') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'status') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'created_at') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'updated_at') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'nombre') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'apellido') ?> </div>

  <div class='col-xs-12'>  <?php // echo $form->field($model, 'orden') ?> </div>

    <div  class='col-xs-12' style="clear: both !important">
        <?= Html::submitButton(Yii::t('app', 'Buscar '), ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
</div>
