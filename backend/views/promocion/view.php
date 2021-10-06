<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Promocion */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Promocions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promocion-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'titulo',
            'descripcion:ntext',
            'estado',
            'fIni',
            'fFin',
            'tipoCondicion',
            'aplicativo',
            'tipoValor',
            'valorMin',
            'valorMax',
            'productosPromo:ntext',
            'tipoPremio',
            'ptjDnto',
            'nombreProducto',
            'banner',
            'productoRegalo',
            'cantidad',
            'productoSeleccionados:ntext',
            'orden',
            'unidadNegocioId',
    ],
    ]) ?>

</div>
