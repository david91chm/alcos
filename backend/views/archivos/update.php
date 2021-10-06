<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Archivos */

$this->title = 'Update Archivos: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Archivos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="archivos-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
