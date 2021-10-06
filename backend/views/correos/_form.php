<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* $model app\models\Correos */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="correos-form">

    <?php $form = ActiveForm::begin(['id' => 'correos-form']); ?>

        <?= $form->field($model, 'emisor')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'receptor')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'contenido')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'fecha')->textInput() ?>

    <?= $form->field($model, 'idemisor')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
