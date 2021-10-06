<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Pertenece */

$this->title = $model->producto_id;
$this->params['breadcrumbs'][] = ['label' => 'Perteneces', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pertenece-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'producto_id',
            'sintomas_id',
            'orden',
    ],
    ]) ?>

</div>
