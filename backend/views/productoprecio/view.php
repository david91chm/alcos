<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @ var $model app\models\Productoprecio */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Productoprecios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="productoprecio-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'producto_id',
            'type_user_idtp',
            'precio',
            'tipo_moneda',
            'fecha_reg',
            'orden',
    ],
    ]) ?>

</div>
