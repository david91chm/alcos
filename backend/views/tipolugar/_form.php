<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\Tipolugar */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="tipolugar-form">

    <?php $form = ActiveForm::begin(['id' => 'tipolugar-form']); ?>

        <?= $form->field($model, 'tipolugar')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'descrip_l')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'orden')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
