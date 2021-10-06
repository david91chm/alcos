<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Comentarios */

$this->title = 'Update Comentarios: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Comentarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="comentarios-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
