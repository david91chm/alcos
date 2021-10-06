<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Muestras */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Muestras', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="muestras-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'producto_id',
            'type_user_idtp',
            'orden',
    ],
    ]) ?>

</div>
