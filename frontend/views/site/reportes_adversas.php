<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @ var $model app\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Reportes';
$this->params['breadcrumbs'][] = $this->title;
$listProductos = \yii\helpers\ArrayHelper::map(\backend\models\Producto::find()->all(), 'id', 'nombre');
$this->registerCssFile("@web/css/jquery-ui.css", [
    'depends' => [\yii\bootstrap\BootstrapAsset::className()],
    'media' => 'print',
], 'css-print-theme');
$this->registerJsFile(
	//'@web/../modules/cms/web/extras/ckeditor/ckeditor.js'
    '@web/js/jquery-ui.js',
    ['depends' => [\yii\web\JqueryAsset::className()]]
);
$this->registerJs('
	$("#reportesadversas-fecha_reaccion_ad").datepicker({
		dateFormat:"yy-mm-dd",
	});
	$("#reportesadversas-fecha_ini_tr").datepicker({
		dateFormat:"yy-mm-dd",
	});
	$("#reportesadversas-fecha_fin_tr").datepicker({
		dateFormat:"yy-mm-dd",
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
?>
<link rel="stylesheet" type="text/css" href="<?= yii::$app->request->BaseUrl; ?>/css/jquery-ui.css" />
<style>
.da-slider .triangle {
    border-top: 40px solid #FDB913;
}

.primary-section .triangle {
    border-top: 40px solid #FDB913;
}
p {
    padding: 10px;
    font-weight: 100;
    color: #000000;
    /*text-align: justify;*/
}

.section{
  padding-bottom: 0px;
}
#reporte_adversa input[type="text"], #reporte_adversa textarea, #reporte_adversa select{
	width:85%;
	border-radius:3px;
}
#reporte_adversa .has-error input[type="text"], #reporte_adversa .has-error select, #reporte_adversa .has-error textarea{
	box-shadow:0px 0px 3px #f00;
}
.alert-success {
  color: #468847;
  background-color: #dff0d8;
  border-color: #d6e9c6;
  padding:10px;
  border-radius:15px;
  text-align:center;
  font-weight:bold;
}

</style>
<!--<div class="site-login center">-->
  <div class="section primary-section" id="contact">
  <div class="container">
<div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
<h2>FORMULARIO DE REPORTE DE POSIBLES REACCIONES ADVERSAS</h2>
</div>
      <div class="container">

	<?php
	if (Yii::$app->session->hasFlash('contactFormSubmitted')){ ?>
		<p class="alert-success">Los Datos se han enviado correctamente</p>
	<?php } ?>
    <br>
    <?php $form = ActiveForm::begin([
		'id'=>'reporte_adversa',
		'fieldConfig' => [
            'template' => "{label}\n{input}\n",
            //'labelOptions' => ['class' => 'col-lg-1 control-label'],
        ]
	]); ?>
	<div class="row">
		<div class="col-md-1"></div>
		<div class="col-md-5">
		<h3>INFORMACIÓN DEL PACIENTE :</h3>
    <?= $form->field($model, 'nombres')->textInput(['maxlength' => true])->label('Nombre(*):') ?>

    <?= $form->field($model, 'apellidos')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'genero')->dropDownList($model->getGeneros(), ['prompt'=>'-Elija una opción-']) ?>

    <?= $form->field($model, 'telefono')->textInput() ?>

    <?= $form->field($model, 'departamento')->dropDownList($model->getDepartamentos(), ['prompt'=>'-Elija una opción-']) ?>

		<h3>INFORMACIÓN DEL NOTIFICADOR :</h3>
    <?= $form->field($model, 'fuente')->dropDownList($model->getFuentes(), ['prompt'=>'-Elija una opción-']) ?>
		<h3>DESCRIPCIÓN DE LA REACCIÓN ADVERSA :</h3>

    <?= $form->field($model, 'descripcion')->textarea(['rows' => 2]) ?>

    <?= $form->field($model, 'dosis_uti')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'fecha_reaccion_ad')->textInput() ?>

		</div>
		<div class="col-md-5">

		<h3>INFORMACIÓN DEL PRODUCTO SOSPECHOSO :</h3>

    <?= $form->field($model, 'producto_id')->dropDownList($listProductos, ['prompt'=>'-Elija una opción-']) ?>
    <?= $form->field($model, 'fecha_ini_tr')->textInput() ?>

    <?= $form->field($model, 'fecha_fin_tr')->textInput() ?>

	<h3>INFORMACIÓN COMPLEMENTARIA DEL PACIENTE:</h3>
    <?= $form->field($model, 'fuma')->dropDownList($model->getFuma(), ['prompt'=>'-Elija una opción-']) ?>

    <?= $form->field($model, 'bebe')->dropDownList($model->getBebidas(), ['prompt'=>'-Elija una opción-']) ?>

    <?= $form->field($model, 'otras_enf')->textarea(['rows' => 2]) ?>
		</div>
		<div class="col-md-1"></div>
	</div>

	<div class="col-md-1"></div>
    <div class="form-group col-md-6"><br/>
        <?= Html::submitButton(Yii::t('app', 'Registrar'), ['class' => 'button button-sp']) ?>
    </div>

    <?php ActiveForm::end(); ?>

      </div>
</div>
</div>
