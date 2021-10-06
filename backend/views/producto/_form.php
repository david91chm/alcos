<?php
/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model backend\models\Producto */

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use backend\models\Clase;
use yii\helpers\Url;
$listClases=Clase::find()->where("clase_id IS NULL")->all();
$listSubClases=Clase::find()->where("clase_id IS NOT NULL")->all();
$listOptionsClase=ArrayHelper::map($listClases, 'id', 'nombre');
$listOptionsSubClase=ArrayHelper::map($listSubClases, 'id', 'nombre');

?>

<link rel="stylesheet" type="text/css" href="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.css'; ?>">
<script src="<?php echo Yii::getAlias('@web') . '/type/drop/dropzone.js'; ?>"></script>



<div class="producto-form row">

    <?php $form = ActiveForm::begin(['id' => 'producto-form']); ?>
	<div class="col-md-3">
		<?= $form->field($model, 'codigo')->textInput(['maxlength' => true, 'disabled'=>'disabled']) ?>
	</div>
	<div class="col-md-9">
		<?= $form->field($model, 'nombre')->textInput(['maxlength' => true, 'disabled'=>'disabled']) ?>
	</div>
	<div class="col-md-6">
		<?= $form->field($model, 'titulo1')->textInput(['maxlength' => true]) ?>
	</div>
	<div class="col-md-6">
		<?= $form->field($model, 'titulo2')->textInput(['maxlength' => true]) ?>
	</div>
	<div class="col-md-12"><hr style="margin-top: 5px; margin-bottom: 5px;"></div>
	<div class="col-md-8">
		<?= $form->field($model, 'receta', ['options'=>['style'=>'display:inline-block;']])->checkbox() ?>
		<?= $form->field($model, 'muestra', ['options'=>['style'=>'display:inline-block;']])->checkBox() ?>
		<?= $form->field($model, 'controlado', ['options'=>['style'=>'display:inline-block;']])->checkBox() ?>
	</div>
	<div class="col-md-4">
		<?= $form->field($model, 'publicar', ['options'=>['style'=>'display:inline-block;']])->checkBox() ?>
	</div>
	<div class="col-md-12"><hr style="margin-top: 5px; margin-bottom: 5px;"></div>
	<div class="col-md-6">
		<?= $form->field($model, 'nuevo', ['options'=>['style'=>'display:inline-block;']])->dropDownList($model->getDist()) ?>
	</div>
	<div class="col-md-6">&nbsp;
		<div class="dropzone" data-url="<?= Url::to(['site/pdf']); ?>" data-response="#producto-doc_pdf" data-maxfiles="1" data-acceptedfiles=".pdf" style="padding: 5px 5px; min-height: 40px;"></div>
		<?= $form->field($model, 'doc_pdf')->hiddenInput()->label(false) ?>
	</div>
	<!--<div class="col-md-4">
	</div>-->
	<div class="col-md-6">
		<?= $form->field($model, 'clase_id')->dropDownList($listOptionsClase,['prompt' => 'Seleccione']) ?>
	</div>
	<div class="col-md-6">
		<?= $form->field($model, 'descripcion')->textInput(['maxlength' => true]) ?>
	</div>
	<div class="col-md-12">
	</div>



    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
