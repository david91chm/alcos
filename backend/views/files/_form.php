<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Files */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="files-form row">

    <?php $form = ActiveForm::begin(['id' => 'files-form', 'options'=>['enctype'=>'multipart/form-data']]); ?>
	
	<?= $form->field($model, 'category', ['options'=>['class'=>'col-md-8']])->dropDownList($model->getCategories()) ?>
	
	<?= $form->field($model, 'publicar', ['options'=>['class'=>'col-md-4']])->checkbox()->label('&nbsp;<br/>') ?>

    <?= $form->field($model, 'imageFile', ['options'=>['class'=>'col-md-12']])->fileInput(['accept' => 'application/pdf']) ?>

    <?= $form->field($model, 'fileLabel', ['options'=>['class'=>'col-md-12']])->textInput() ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
