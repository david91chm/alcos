<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Pedido */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="pedido-form">

    <div class="alert alert-<?= $class ?>" role="alert">
    	<p><?= $message ?></p>
    </div>

    <div class="form-group" style='text-align: right; '>
    	<?= Html::Button('Cancelar', ['id'=>'btnCancelar', 'class' => 'btn btn-default']) ?>
    </div>

</div>