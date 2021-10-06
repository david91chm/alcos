<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @ var $model app\models\Notificaciones */
/* @var $form yii\widgets\ActiveForm */
?>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.css'; ?>">
<script src="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.js'; ?>"></script>
<div class="notificaciones-form">

<?php $form = ActiveForm::begin(['id' => 'notificaciones-form']); ?>

  <?= $form->field($model, 'orden')->hiddenInput()->label(false) ?>
<div class="dropzone" data-url="<?= Url::to(['site/upload']); ?>" data-response="#notificaciones-imagen">
      <?= $form->field($model, 'imagen')->hiddenInput()->label(false) ?>
</div>
    <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descripcion')->textarea(['rows' => 6]) ?>


   <?= $form->field($model, 'token')->hiddenInput()->label(false)?>

    <?= $form->field($model, 'keytool')->hiddenInput()->label(false) ?>

   <?= $form->field($model, 'fecha')->hiddenInput()->label(false) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
