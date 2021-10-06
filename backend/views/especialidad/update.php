<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Especialidad */

$this->title = 'Update Especialidad: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Especialidads', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="especialidad-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
