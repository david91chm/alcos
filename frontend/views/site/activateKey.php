<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\ActivateUserForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;

$this->title = 'Activar Cuenta';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container">
	<div class="row">
		<div class="col-md-12">
			<h1><?= Html::encode($this->title) ?></h1>
			<p>Por favor llene el siguiente formulario para registrarse en el sistema.</p>
		</div>
		
	    
		<div class="col-md-7" style="background: #ddd; padding: 15px; border-radius: 10px;">		
            <?php $form = ActiveForm::begin(['id' => 'reset-password-form']); ?>

                <?= $form->field($model, 'username', ['options'=>['class'=>'col-md-5']])->textInput(['disabled'=>$model->username?true:false]) ?>
                <div class="col-md-12"></div>
                <?= $form->field($model, 'password', ['options'=>['class'=>'col-md-6']])->passwordInput() ?>
                <?= $form->field($model, 'password2', ['options'=>['class'=>'col-md-6']])->passwordInput() ?>
                
                <?= $form->field($model, 'firstName', ['options'=>['class'=>'col-md-6']])->textInput() ?>
                <?= $form->field($model, 'lastName', ['options'=>['class'=>'col-md-6']])->textInput() ?>
                
                <?= $form->field($model, 'email', ['options'=>['class'=>'col-md-8']])->textInput(['disabled'=>$model->username?true:false]) ?>
                <?= $form->field($model, 'phone', ['options'=>['class'=>'col-md-4']])->textInput() ?>

                <div class="form-group col-md-12">
                	<br/>
                    <?= Html::submitButton('Activar cuenta', ['class' => 'button button-sp']) ?>
                </div>

            <?php ActiveForm::end(); ?>
		</div>
		<div class="col-md-5">
			<img src="<?= yii::$app->request->BaseUrl; ?>/images/cuenta.jpg" alt="" style="width:360px;">
		</div>
	</div>
</div>
