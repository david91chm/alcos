<?php

/* @var $this yii\web\View */
/* @var $model backend\models\Promocion */

$this->title = 'Crear Promocion';
$this->params['breadcrumbs'][] = ['label' => 'Promocions', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="promocion-create">
	<h1><?= $this->title ?></h1>

    <?= $this->render('_form', [
    	'model' => $model,
    	'listInUN'=>$listInUN
    ]) ?>

</div>
