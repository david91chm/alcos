<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\ResetPasswordForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Restablecer la contraseña';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="section primary-section">
	<div class="container">
		<div class="site-reset-password" style="padding-top: 30px; padding-bottom:30px;">
			<h1 class="text-center"><?= Html::encode($this->title) ?></h1>

			<p class="text-center">Escriba su nueva contraseña:</p>

			<div class="row">
				<div class="col-lg-4 col-xs-10" style="margin: auto; float: none;">
            <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>
				<?= $form->field($model, 'username')->textInput(['disabled' => true])->label('Usuario') ?>
                <?= $form->field($model, 'password')->passwordInput(['autofocus' => true])->label('Nueva contraseña') ?>
                <?= $form->field($model, 'password2')->passwordInput()->label('Repita contraseña') ?>

                <div class="form-group">
                    <?= Html::submitButton('Guardar', ['class' => 'btn btn-primary']) ?>
                </div>

            <?php ActiveForm::end(); ?>
        </div>
			</div>
		</div>
	</div>
</div>
