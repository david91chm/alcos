<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Banner */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="banner-form">

    <?php

$form = ActiveForm::begin([
	'id' => 'banner-form',
	'options' => [
		'enctype' => 'multipart/form-data'
	]
]);
?>

    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'imageFile')->fileInput(['accept' => 'image/png, image/jpeg'])->label('Seleccione imagen') ?>

    <?= $form->field($model, 'descripcion')->textInput(['maxlength' => true]) ?>
    <div class="row">
        <div class="col-xs-8">
             <?= $form->field($model, 'enlace')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-xs-4">
           <?php $var = [ 'movil' => 'movil', 'web' => 'web']; ?>

 <?= $form->field($model, 'tipo')->dropDownList($var, ['prompt' => 'Seleccione Uno' ]);  ?>
        </div>
    </div>

   

    <div class="form-group" style='display: none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
