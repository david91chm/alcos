<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\Sesiones */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="sesiones-form">

    <?php $form = ActiveForm::begin(['id' => 'sesiones-form']); ?>

        <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'iduser')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'horainicio')->textInput() ?>

    <?= $form->field($model, 'horacierre')->textInput() ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
