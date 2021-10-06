<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\models\Producto */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="dropzone" data-url="<?= Url::to(['site/pdf']); ?>" data-response="#producto-doc_pdf" data-maxfiles="10"></div>
<link rel="stylesheet" type="text/css" href="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.css'; ?>">
<script src="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.js'; ?>"></script>

<div class="producto-form row">

    <?php $form = ActiveForm::begin(['id' => 'archivos-form']); ?>
	<!--<div class="col-md-3">
		<?= $form->field($model, 'producto_id')->textInput(['maxlength' => true]) ?>
	</div>-->
	<div class="col-md-12">
		<?= $form->field($model, 'archivo')->textInput(['maxlength' => true]) ?>
	</div>
	<div class="col-md-3">
		<?= $form->field($model, 'tipo')->dropDownList([0=>'Otros', 'Images', 'Videos'],['maxlength' => true]) ?>
	</div>
	<div class="col-md-12">
	</div>
	<div class="col-md-6">
		<?php //$form->field($model, 'subclase_id')->textInput(['maxlength' => true]) ?>
	</div>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
