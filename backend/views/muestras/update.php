<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Muestras */

$this->title = 'Update Muestras: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Muestras', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="muestras-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
