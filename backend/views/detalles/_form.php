<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Detalles */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="detalles-form">

    <?php $form = ActiveForm::begin(['id' => 'detalles-form']); ?>

        <?= $form->field($model, 'codigo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nombre')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'nombreWeb')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'claseId')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'docPdf')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'precio')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'estado')->textInput() ?>

    <?= $form->field($model, 'puntos')->textInput() ?>

    <?= $form->field($model, 'cantidad')->textInput() ?>

    <?= $form->field($model, 'lineaId')->textInput() ?>

    <?= $form->field($model, 'bitbolId')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'productosId')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'promocionId')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton(Yii::t('app', 'Save'), ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
