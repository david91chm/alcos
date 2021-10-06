<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Sintomas */

$this->title = 'Create Sintomas';
$this->params['breadcrumbs'][] = ['label' => 'Sintomas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sintomas-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
