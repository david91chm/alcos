<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Unidadnegocio */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Unidadnegocios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="unidadnegocio-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'codigo',
            'unidadnegocio',
            'lugar_id',
            'orden',
    ],
    ]) ?>

</div>
