<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \common\models\LoginForm */

use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;

$this->title = 'Login';
$this->params['breadcrumbs'][] = $this->title;
?>
<?php $form = ActiveForm::begin([
	'id' => 'login-form',
	'layout' => 'horizontal',
	'fieldConfig' => [
		'template' => "\n<div>{input}</div>\n<div>{error}</div>",
		'labelOptions' => ['class' => 'col-lg-1 control-label'],
	],
]);
?>
<div class="section primary-section">
<div class="container">
<div class="row text-center" style="padding-top: 30px; padding-bottom:30px;" >
	<div class="col-md-1">

	</div>
	<div class="col-md-5">
		<img src="<?= yii::$app->request->BaseUrl; ?>/images/sesion.png" alt="">
	</div>
	<div class="col-md-5" style="background:#ddd; padding: 20px;">
<div class="row text-center" style="padding:15px;">

	<!--<div class="col-md-3">
		<img src="<?= yii::$app->request->BaseUrl; ?>/images/alcos.png" alt="">
	</div>-->
			<h1  style="color: #fdb913; font-size: 40px;">Iniciar Sesión</h1>

</div>

	<div class="row">

		<div class="col-md-2">

		</div>
		<div class="col-md-8" style="padding-top: 15px;">
				<?= $form->field($model, 'username')->textInput(['autocomplete'=>'off', 'autofocus' => true, 'placeholder'=>'Usuario', 'style' => 'padding:20px;']) ?>
			<?= $form->field($model, 'password')->passwordInput(['placeholder'=>'Contraseña', 'style' => 'padding:20px;']) ?>
					<?= Html::submitButton('Ingresar', ['class' => 'button button-sp', 'name' => 'login-button']) ?>
		<p style="padding-top:10px; font-size:14px;"><a href="<?= Url::to(["/site/request-password-reset"]) ?>" title="Registrarse" style="color:blue">¿Tiene problemas para iniciar sesión?</a> </p>

		</div>
		</div>
		<div class="row" style="padding-top:20px;">
			<div class="col-md-7">
				<p style="font-size:14px;">¿No tiene cuenta? <a href="<?= Url::to(["/account/registrate"]) ?>" title="Registrarse" style="color:blue">Regístrese ahora</a> </p>
			</div>
			<div class="col-md-5">
					<p style="font-size:14px;"><a href="<?= Url::to(["/account/login-key"]) ?>" title="Registrarse" style="color:blue">Ingresar con Clave por primera vez</a> </p>
			</div>
		</div>
	</div>
</div>
</div>
</div>
<?php
//$hash = password_hash("David91", PASSWORD_BCRYPT);
//print $hash;

ActiveForm::end(); ?>
