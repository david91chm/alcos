<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Detalles */

$this->title = Yii::t('app', 'Update Detalles: {nameAttribute}', [
    'nameAttribute' => $model->id,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Detalles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="detalles-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
