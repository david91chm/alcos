<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\Lugar */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="lugar-form">

    <?php $form = ActiveForm::begin(['id' => 'lugar-form']); ?>

        <?= $form->field($model, 'nombre_l')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'latitud')->textInput() ?>

    <?= $form->field($model, 'longitud')->textInput() ?>

    <?= $form->field($model, 'coords')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'tipolugar_id')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'lugar_id')->textInput(['maxlength' => true]) ?>

    <div class="form-group" style='display:none'>
    <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

<?php ActiveForm::end(); ?>

</div>
