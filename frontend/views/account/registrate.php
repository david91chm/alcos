<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\SignupForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Regístrate';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="section primary-section" style="min-height:600px;">
	
<div class="container">
	<?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
<div class="row" style="padding-top:30px;">
	<div class="col-md-1">

	</div>
	<div class="col-md-6" style="background: #ddd; ">
		<div class="row text-center" style="padding:15px;">

			<!--<div class="col-md-3">
				<img src="<?= yii::$app->request->BaseUrl; ?>/images/alcos.png" alt="">
			</div>-->
					<h1  style="color: #fdb913; font-size: 40px;">REGISTRARSE</h1>
<p>Por favor llene el siguiente formulario para registrarse en el sistema.</p>
		</div>
		<div class="row">
			<div class="col-md-1">

			</div>
				<div class="col-md-10">
		<div class="row">
			<div class="col-md-6">
				<?= $form->field($model, 'first_name')->textInput(['placeholder'=>'Nombres', 'style' => 'padding:20px;'])->label(false) ?>
			</div>
			<div class="col-md-6">
					<?= $form->field($model, 'last_name')->textInput(['placeholder'=>'Apellidos', 'style' => 'padding:20px;'])->label(false) ?>
			</div>
		</div>

			<?= $form->field($model, 'email')->textInput(['placeholder'=>'Correo electrónico', 'style' => 'padding:20px;'])->label(false) ?>

	<?= $form->field($user, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'Contraseña', 'style' => 'padding:20px;'])->label(false) ?>

	<?= $form->field($user, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>'Repita contraseña', 'style' => 'padding:20px;'])->label(false) ?>
</div>
<div class="col-md-12 form-group text-center" style="padding-bottom:20px;">
		<?= Html::submitButton('Crear cuenta',['class' => 'button button-sp', 'name' => 'sign-button']) ?>
</div>
		</div>
	</div>
	<div class="col-md-4">
		<img src="<?= yii::$app->request->BaseUrl; ?>/images/cuenta.jpg" alt="" style="width:360px;">
	</div>
</div>


						<?php ActiveForm::end(); ?>


</div>
</div>
