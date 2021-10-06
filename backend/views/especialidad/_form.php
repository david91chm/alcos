<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Especialidad */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="especialidad-form">

    <?php $form = ActiveForm::begin(['id' => 'especialidad-form']); ?>

    <?= $form->field($model, 'codigo')->textInput(['disabled' => true]) ?>

    <?= $form->field($model, 'especialidad')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descripcion')->textarea(['rows' => 1]) ?>
    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
