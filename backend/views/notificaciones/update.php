<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @ var $model app\models\Notificaciones */

$this->title = 'Update Notificaciones: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Notificaciones', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="notificaciones-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
