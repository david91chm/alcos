<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Sintomas */

$this->title = 'Update Sintomas: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Sintomas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="sintomas-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
