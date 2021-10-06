<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* $model app\models\Correos */

$this->title = 'Update Correos: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Correos', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="correos-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
