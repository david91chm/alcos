<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @ var $model app\models\Productoprecio */

$this->title = 'Update Productoprecio: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Productoprecios', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="productoprecio-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
