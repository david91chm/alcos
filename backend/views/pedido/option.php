<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Pedido */
/* @var $form yii\widgets\ActiveForm */
$title = '';
if($model->codigo_transac){
	$title = "Estás seguro de anular este pedido";
	$class = 'danger';
}
if($model->estado == 0){
	$title = "Estás seguro de aprobar este pedido";
	$class = "info";
}
?>

<div class="pedido-form">

    <?php $form = ActiveForm::begin(['id' => 'option-form']); ?>

    <div class="alert alert-<?= $class ?>" role="alert">
    	<h4>¿<?= $title ?>?</h4>
    </div>

    <div class="form-group" style='text-align: right; '>
    	<?= Html::submitButton('Aceptar', ['id'=>'btnOk', 'class' => 'btn btn-'.$class]) ?>
    	<?= Html::Button('Cancelar', ['id'=>'btnCancelar', 'class' => 'btn btn-default']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>