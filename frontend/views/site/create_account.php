<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\SignupForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Create Account';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-signup col-lg-9" style="margin:auto; float:none;">
    <h1><?= Html::encode($this->title) ?></h1>

	<?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>

    <div class="row">
        <div class="col-lg-6">
			<?= $form->field($model, 'first_name')->textInput() ?>
        </div>
        <div class="col-lg-6">
			<?= $form->field($model, 'last_name')->textInput() ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
			<?= $form->field($model, 'doc_id') ?>
        </div>
        <div class="col-lg-4">
            <?= $form->field($model, 'phone') ?>
        </div>
        <div class="col-lg-4">
            <?= $form->field($model, 'phone_mobile') ?>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4">
			<?= $form->field($model, 'email') ?>
		</div>
        <div class="col-lg-5">
			<?= $form->field($model, 'address') ?>
		</div>
        <div class="col-lg-3">
			<?= $form->field($model, 'city') ?>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-4">
			<?= $form->field($user, 'username')->textInput(['maxlength' => true]) ?>
        </div>
        <div class="col-lg-4">
			<?= $form->field($user, 'contrasena1')->passwordInput(['maxlength' => true, 'placeholder'=>'']) ?>
        </div>
        <div class="col-lg-4">
			<?= $form->field($user, 'contrasena2')->passwordInput(['maxlength' => true, 'placeholder'=>'']) ?>
        </div>
    </div>
	<div class="form-group">
		<?= Html::submitButton('Crear', ['class' => 'btn btn-primary', 'name' => 'signup-button']) ?>
	</div>

            <?php ActiveForm::end(); ?>
</div>
