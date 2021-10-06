<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @ var $model app\models\search\PageSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="page-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'idp') ?>

    <?= $form->field($model, 'titulo') ?>

    <?= $form->field($model, 'contentpage') ?>

    <?= $form->field($model, 'layout_pag') ?>

    <?= $form->field($model, 'text_style') ?>

    <?php // echo $form->field($model, 'atributos_add') ?>

    <?php // echo $form->field($model, 'fecha_create') ?>

    <?php // echo $form->field($model, 'user_idp') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-default']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
