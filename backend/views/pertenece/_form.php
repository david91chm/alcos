<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Pertenece */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="pertenece-form">

    <?php $form = ActiveForm::begin(['id' => 'pertenece-form']); ?>

        <?= $form->field($model, 'producto_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'sintomas_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
