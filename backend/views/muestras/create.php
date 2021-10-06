<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Muestras */

$this->title = 'Create Muestras';
$this->params['breadcrumbs'][] = ['label' => 'Muestras', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="muestras-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
