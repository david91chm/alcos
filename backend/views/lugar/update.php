<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @ var $model app\models\Lugar */

$this->title = 'Update Lugar: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Lugars', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idl, 'url' => ['view', 'id' => $model->idl]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lugar-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
