<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/*  $model app\models\Correos */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Correos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="correos-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'emisor',
            'receptor',
            'contenido:ntext',
            'orden',
            'fecha',
            'idemisor',
    ],
    ]) ?>

</div>
