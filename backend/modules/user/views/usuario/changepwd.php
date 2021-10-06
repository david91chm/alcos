<?php
use yii\bootstrap\ActiveForm;
use yii\helpers\Html;
use backend\models\PagoSip;

?>

<?php

/*$ar = new PagoSip();
$ar->generarToken();
$estado = $ar->estadoTransaccion('qr_5f43f44c26093');
print '<pre>';
print_r($estado);
//print $ar->token;
print '</pre>';*/
//print uniqid('kp_');

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */
$this->title = 'Cambiar mi contraseña';
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
	<div class="col-md-8" style="margin: auto; float: none">
	<?php $form = ActiveForm::begin([
		'options' => [
			'class' => 'form-signin',
			'style' => 'max-width: 400px;'
		],
		'fieldConfig' => [
			//'template' => "{label}\n<div class=\"col-md-9 col-xs-9\">{input}</div>\n<div class=\"col-md-12\">{error}</div>",
			'template' => "{label}{input}{error}",
			//'labelOptions' => ['class' => 'sr-only'],
		],
	]); ?>
    <h2 class="form-signin-heading"><?= Html::encode($this->title) ?></h2>

    <?= $form->field($model, 'username')->textInput(['maxlength' => true, 'placeholder'=>'Nombre de Usuario', 'disabled'=>true]) ?>

	<?= $form->field($model, 'beforePassword')->passwordInput(['maxlength' => true, 'placeholder'=>'Contraseña']) ?>
	
    <?= $form->field($model, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'Contraseña']) ?>
	
    <?= $form->field($model, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>'Repita la Contraseña']) ?>

    <div class="form-group">
        <?= Html::submitButton('Aceptar', ['class' => 'btn btn-lg btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>
	</div>
</div>
