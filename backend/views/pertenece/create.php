<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Pertenece */

$this->title = 'Create Pertenece';
$this->params['breadcrumbs'][] = ['label' => 'Perteneces', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="pertenece-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
