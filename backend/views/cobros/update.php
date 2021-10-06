<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Cobros */

$this->title = 'Update Cobros: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Cobros', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="cobros-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
