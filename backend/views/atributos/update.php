<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Atributos */

$this->title = 'Update Atributos: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Atributos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="atributos-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
