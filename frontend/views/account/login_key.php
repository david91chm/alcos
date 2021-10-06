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
<div class="section primary-section " id="blog" style="min-height: 100vh;">
<div class="container">
	<div class="row text-center">

		<div class="col-md-2">

		</div>
		<div class="col-md-8">

			<div class="row form-group" style="background: #ddd; padding: 20px; margin:20px;">
				<div class="col-md-2">

				</div>
				<div class="col-md-8">
					<div class="row text-center" style="padding:15px;">
								<h1  style="color: #fdb913; font-size: 40px;">Iniciar Sesión</h1>
			<p style="font-size: 16px;">Por favor ingrese su código de cliente y clave proporcionados para activar su cuenta. </p>
					</div>

					<?= Html::textInput("clienteCode","", ['autocomplete'=>'off', 'autofocus' => true, 'placeholder'=>'Código de Cliente', 'style' => 'padding:10px;']) ?>
					<br/><br/>
					<?= Html::passwordInput("key_secret","", ['autofocus' => true, 'placeholder'=>'Clave secreta', 'style' => 'padding:10px;']) ?>
					<p class="alert danger"><?= $error ?></p>

							<div class="form-group" style="padding-top:10px;">
									<?= Html::submitButton('Ingresar', ['class' => 'button button-sp', 'name' => 'login-button']) ?>
							</div>

				</div>
			</div>
		</div>

	</div>
</div>
</div>
<?php
$hash = password_hash("David91", PASSWORD_BCRYPT);
//print $hash;

ActiveForm::end(); ?>
