<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Clase */

$this->title = 'Update Clase: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Clases', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="clase-update">



    <?= $this->render('_form', [
    'model' => $model,
           'ex' => 2
    ]) ?>

</div>
