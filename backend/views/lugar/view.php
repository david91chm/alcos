<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @ var $model app\models\Lugar */

$this->title = $model->idl;
$this->params['breadcrumbs'][] = ['label' => 'Lugars', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lugar-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'idl',
            'nombre_l',
            'latitud',
            'longitud',
            'coords:ntext',
            'tipolugar_id',
            'lugar_id',
    ],
    ]) ?>

</div>
