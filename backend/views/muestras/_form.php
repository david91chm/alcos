<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Muestras */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="muestras-form">

    <?php $form = ActiveForm::begin(['id' => 'muestras-form']); ?>

        <?= $form->field($model, 'producto_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'type_user_idtp')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
