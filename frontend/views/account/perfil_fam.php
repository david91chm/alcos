<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\widgets\ActiveForm */
/* @var $model backend\modules\user\models\Personas */
$this->title = 'Mi perfil';
?>

<div class="person-form">
<h1><?= $this->title; ?></h1>
<?php if (Yii::$app->session->hasFlash('success')): ?>
    <div class="alert alert-success alert-dismissable">
         <button aria-hidden="true" data-dismiss="alert" class="close" type="button"><i class="icon fa fa-close"></i></button>
         <h4><i class="icon fa fa-check"></i> Actualizar datos</h4>
         <p><?= Yii::$app->session->getFlash('success') ?></p>
    </div>
<?php endif; ?>
    <?php $form = ActiveForm::begin(); ?>
	<div class="row" >
	
    <?= $form->field($model, 'razon_social', ['options'=>['class'=>'col-md-7']])->textInput(['maxlength' => true])->label('Nombre o  Razon Social') ?>
    
    <?= $form->field($model, 'doc_id', ['options'=>['class'=>'col-md-4']])->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'first_name', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true]) ?>
    
    <?= $form->field($model, 'last_name', ['options'=>['class'=>'col-md-6']])->textInput(['maxlength' => true]) ?>
    <div class="row" style="clear: both"></div>

    <?= $form->field($model, 'email', ['options'=>['class'=>'col-md-5']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone_mobile', ['options'=>['class'=>'col-md-3']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'phone', ['options'=>['class'=>'col-md-3']])->textInput() ?>
	<div class="row" style="clear: both"></div>
    <?php $form->field($model, 'picture')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'address', ['options'=>['class'=>'col-md-7']])->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'city', ['options'=>['class'=>'col-md-4']])->textInput(['maxlength' => true]) ?>

    <?php $form->field($model, 'sexo')->textInput(['maxlength' => true]) ?>

    <?php $form->field($model, 'birth_date')->textInput() ?>

    <?php $form->field($model, 'nationality')->textInput(['maxlength' => true]) ?>
	
	</div>
    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
