<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @ var $model app\models\Tipolugar */

$this->title = 'Update Tipolugar: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Tipolugars', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idtl, 'url' => ['view', 'id' => $model->idtl]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tipolugar-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
