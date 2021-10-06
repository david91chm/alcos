<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Comentarios */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="comentarios-form">

    <?php $form = ActiveForm::begin(['id' => 'comentarios-form']); ?>

        <?= $form->field($model, 'pregunta')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'respuesta')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'fecharegistro')->textInput() ?>

    <?= $form->field($model, 'user_idu')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'comentarios_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'token')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'pushid')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'producto_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'medio')->textInput() ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
