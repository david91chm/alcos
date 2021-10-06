<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Detalles */

$this->title = Yii::t('app', 'Create Detalles');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Detalles'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="detalles-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
