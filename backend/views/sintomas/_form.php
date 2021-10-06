<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Sintomas */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sintomas-form">

    <?php $form = ActiveForm::begin(['id' => 'sintomas-form']); ?>

        <?= $form->field($model, 'nombre_sintoma')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'orden')->hiddenInput(['maxlength' => true])->label(false) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
