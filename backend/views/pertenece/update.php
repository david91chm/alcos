<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Pertenece */

$this->title = 'Update Pertenece: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Perteneces', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->producto_id, 'url' => ['view', 'producto_id' => $model->producto_id, 'sintomas_id' => $model->sintomas_id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="pertenece-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
