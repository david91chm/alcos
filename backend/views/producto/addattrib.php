<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model backend\models\Producto */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="producto-form">
    <?php $form = ActiveForm::begin(['id' => 'atrib_prod-form']); ?>
    <label><?= $attr->titulo ?></label>
    <p><?= Html::textArea("dataAttr", $dataAttr["descripcion"], ['style'=>'width:100%; resize: vertical;', 'class'=>'form-control', 'rows'=>6]) ?></p>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
