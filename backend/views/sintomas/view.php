<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Sintomas */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Sintomas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sintomas-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'nombre_sintoma',
            'orden',
    ],
    ]) ?>

</div>
