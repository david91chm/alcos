<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @ var $model app\models\Page */

$this->title = Yii::t('app', 'Crear Página');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Páginas'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-create">

	<h1><?= Html::encode($this->title) ?></h1>
	<div class="text-right">
	<?php Html::a(Yii::t('app', 'Editar por Código <i class="fa fa-code"></i>'), ['', 'type' => $typeEdit==1?0:1], ['class' => 'btn btn-primary']) ?>
	</div>
    <?php
	echo $this->render('_form', ['model' => $model]);
	?>

</div>
