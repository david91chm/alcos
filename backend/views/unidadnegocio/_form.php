<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Unidadnegocio */
/* @var $form yii\widgets\ActiveForm */
$ah = new \yii\helpers\ArrayHelper();
$listStock = $ah->map($listStock, 'calm', function($model) {
	return $model['calm'].' - '.$model['desc'];
});

$listVend = $ah->map($listVend, 'codigo_vendedor', function($model) {
	return $model['usuario_vendedor'].' - '.$model['nombre_vendedor'];
});
$listDepto = $ah->map(\backend\models\Lugar::find()->all(), 'idl', 'nombre_l');
?>

<div class="unidadnegocio-form row">

    <?php $form = ActiveForm::begin(['id' => 'unidadnegocio-form']); ?>

    <?= $form->field($model, 'codigo', ['options'=>['class'=>'col-md-4']])->textInput(['disabled' => true]) ?>

    <?= $form->field($model, 'unidadnegocio', ['options'=>['class'=>'col-md-8']])->textInput(['disabled' => true]) ?>

	<?= $form->field($model, 'stockCode', ['options'=>['class'=>'col-md-12']])->dropDownList($listStock, ['maxlength' => true]) ?>
	
	<?= $form->field($model, 'vendedor_web', ['options'=>['class'=>'col-md-12']])->dropDownList($listVend, ['maxlength' => true]) ?>

    <?= $form->field($model, 'lugar_id', ['options'=>['class'=>'col-md-4']])->dropDownList($listDepto, ['maxlength' => true]) ?>
    
    <?= $form->field($model, 'name', ['options'=>['class'=>'col-md-4']])->textInput(['maxlength' => true]) ?>

	<?= $form->field($model, 'phone', ['options'=>['class'=>'col-md-4']])->textInput(['maxlength' => true]) ?>
	
	<?= $form->field($model, 'address', ['options'=>['class'=>'col-md-12']])->textarea(['maxlength' => true, 'rows'=>1]) ?>
	
	<?= $form->field($model, 'cel', ['options'=>['class'=>'col-md-12']])->textInput() ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
