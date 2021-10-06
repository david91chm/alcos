<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Detalles */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Detalles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="detalles-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'codigo',
            'nombre',
            'nombreWeb',
            'claseId',
            'docPdf',
            'precio',
            'estado',
            'puntos',
            'cantidad',
            'lineaId',
            'bitbolId',
            'productosId',
            'promocionId',
    ],
    ]) ?>

</div>
