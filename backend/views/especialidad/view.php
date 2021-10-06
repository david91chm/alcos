<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Especialidad */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Especialidads', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="especialidad-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'codigo',
            'especialidad',
            'descripcion:ntext',
            'orden',
    ],
    ]) ?>

</div>
