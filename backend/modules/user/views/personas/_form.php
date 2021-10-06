<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model backend\modules\user\models\Person */
/* @var $form yii\widgets\ActiveForm */
?>

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'first_name', ['options'=>['class'=>'col-md-12']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'last_name', ['options'=>['class'=>'col-md-12']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'email', ['options'=>['class'=>'col-md-12']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_mobile', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone', ['options'=>['class'=>'col-md-6']])->textInput() ?>

    <?php /*$form->field($model, 'doc_id', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'razon_social', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true])*/ ?>

    <?= $form->field($model, 'address', ['options'=>['class'=>'col-md-12']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'city', ['options'=>['class'=>'col-md-12']])->textInput(['maxlength' => true]) ?>

    <div class="form-group col-md-12">
    	<br>
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
    