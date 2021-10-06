<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Cobros */

$this->title = 'Create Cobros';
$this->params['breadcrumbs'][] = ['label' => 'Cobros', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cobros-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
