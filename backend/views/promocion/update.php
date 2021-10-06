<?php
/* @var $this yii\web\View */
/* @var $model backend\models\Promocion */

$this->title = 'Editar Promocion: '.$model->titulo;
$this->params['breadcrumbs'][] = ['label' => 'Promocions', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Editar';
?>
<div class="promocion-update">
	<h1><?= $this->title ?></h1>
    <?= $this->render('_form', [
    	'model' => $model,
    	'listInUN'=>$listInUN
    ]) ?>

</div>
