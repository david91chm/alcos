<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @ var $model app\models\Productoprecio */

$this->title = 'Create Productoprecio';
$this->params['breadcrumbs'][] = ['label' => 'Productoprecios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="productoprecio-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
