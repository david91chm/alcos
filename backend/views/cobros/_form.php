<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Cobros */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="cobros-form">

    <?php $form = ActiveForm::begin(['id' => 'cobros-form']); ?>

    <?= $form->field($model, 'nroCxC')->textInput() ?>

    <?= $form->field($model, 'fechaReg')->textInput() ?>

    <?= $form->field($model, 'fechaVto')->textInput() ?>

    <?= $form->field($model, 'importeTotal')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'saldoImporte')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nroAutoriz')->textInput() ?>

    <?= $form->field($model, 'fechaPago')->textInput() ?>

    <?= $form->field($model, 'codigoPago')->textInput() ?>

    <?= $form->field($model, 'tipoTjt')->textInput() ?>

    <?= $form->field($model, 'nroTjt')->textInput() ?>

    <?= $form->field($model, 'codigoTransac')->textInput() ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
