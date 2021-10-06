<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Pedido */

$this->title = 'Create Pedido';
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pedido-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
