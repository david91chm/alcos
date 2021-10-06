<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;

/* @var $this yii\web\View */
/* @var $model backend\models\Producto */
/* @var $form yii\widgets\ActiveForm */
$arrHelp=new ArrayHelper;
$sintomas=\backend\models\Sintomas::find()->all();
$listSintomas=$arrHelp->map($sintomas, 'id', 'nombre_sintoma');
?>

<div class="producto-form row">

    <?php $form = ActiveForm::begin(['id' => 'pertenece-form']); ?>
	<!--<div class="col-md-3">
		<?= $form->field($model, 'producto_id')->textInput(['maxlength' => true]) ?>
	</div>-->
	<div class="col-md-12">
		<?= $form->field($model, 'sintomas_id')->dropDownList($listSintomas, ['maxlength' => true]) ?>
	</div>
	<div class="col-md-12">
	</div>
	<div class="col-md-6">
		<?php //$form->field($model, 'subclase_id')->textInput(['maxlength' => true]) ?>
	</div>

    <!--<div class="form-group" style='display:block'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>-->

<?php ActiveForm::end(); ?>

</div>