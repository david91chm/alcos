<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Atributos */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="atributos-form">

    <?php $form = ActiveForm::begin(['id' => 'atributos-form']); ?>

        <?= $form->field($model, 'titulo')->textInput(['maxlength' => true]) ?>

    <?php //$form->field($model, 'atributo_id')->textInput(['maxlength' => true]) ?>

    <?php //$form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
