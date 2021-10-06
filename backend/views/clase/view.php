<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Clase */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Clases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="clase-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'nombre',
            'descripcion:ntext',
            'clase_id',
            'orden',
    ],
    ]) ?>

</div>
