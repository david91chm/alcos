<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @v ar $model app\models\LoginForm */
use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\captcha\Captcha;

$this->title = 'Atención al ciente';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJsFile(
	// '@web/../modules/cms/web/extras/ckeditor/ckeditor.js'
	'@web/js/jquery-ui.js', [
		'depends' => [
			\yii\web\JqueryAsset::className()
		]
	]);
$this->registerJs('
	$("#reportesadversas-fecha_reaccion_ad").datepicker({
		format:"dd/mm/yy",
	});
	$("#reportesadversas-fecha_ini_tr").datepicker({
		format:"dd/mm/yy",
	});
	$("#reportesadversas-fecha_fin_tr").datepicker({
		format:"dd/mm/yy",
	});
    ', yii\web\View::POS_READY, 'my-button-handler');
?>
<link rel="stylesheet" type="text/css"
	href="<?= yii::$app->request->BaseUrl; ?>/css/jquery-ui.css" />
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

.section {
	padding-bottom: 0px;
}

#reporte_adversa input[type="text"], #reporte_adversa textarea,
	#reporte_adversa select {
	width: 85%;
	border-radius: 3px;
}

#reporte_adversa .has-error input[type="text"], #reporte_adversa .has-error select,
	#reporte_adversa .has-error textarea {
	box-shadow: 0px 0px 3px #f00;
}

.alert-success {
	color: #468847;
	background-color: #dff0d8;
	border-color: #d6e9c6;
	padding: 10px;
	border-radius: 15px;
	text-align: center;
	font-weight: bold;
}
.form-group{
	margin-bottom: 0px;
}
.form-group .help-block {
    margin-top: 0px;
    margin-bottom: 0px;
}
</style>
<!--<div class="site-login center">-->
<div class="section primary-section" id="contact">
	<div class="container">
		<div class="row text-center"
			style="border-bottom: 1px solid #ddd; margin-bottom: 20px;">
			<h2>Atención al Cliente</h2>
			<p>Estamos a su servicio, responderemos cualquier consulta.</p>
		</div>
		<div class="row" style="padding-bottom: 50px;">
			<div class="col-md-3"></div>
			<div class="col-md-6" style="background: #ddd; padding: 30px;">
				<?php $form = ActiveForm::begin(['id' => 'contact-form']); ?>

                <?= $form->field($model, 'name')->textInput(['autofocus' => true]) ?>
                
                <?= $form->field($model, 'lastName')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'phone') ?>

                <?= $form->field($model, 'email') ?>

                <?= $form->field($model, 'body')->textarea(['rows' => 6]) ?>

                <?= $form->field($model, 'verifyCode')->widget(Captcha::className(), [
                    'template' => '<div class="row"><div class="col-lg-5">{image}</div><div class="col-lg-7">{input}</div></div>',
                ]) ?>

                <div class="form-group">
                    <?= Html::submitButton('Enviar', ['class' => 'btn btn-primary', 'name' => 'contact-button']) ?>
                </div>

            <?php ActiveForm::end(); ?>
			</div>
		</div>
	</div>
</div>
