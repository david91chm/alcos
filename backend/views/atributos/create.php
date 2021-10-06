<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Atributos */

$this->title = 'Create Atributos';
$this->params['breadcrumbs'][] = ['label' => 'Atributos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="atributos-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
