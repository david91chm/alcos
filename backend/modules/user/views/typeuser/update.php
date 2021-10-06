<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\TypeUser */

$this->title = Yii::t('app', 'Editar perfil de Usuario', [
    'nameAttribute' => $model->idtp,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Type Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idtp, 'url' => ['view', 'id' => $model->idtp]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="type-user-update">

    <!--<h1><?= Html::encode($this->title) ?></h1>-->
	
    <?= $this->render('_form', [
        'model' => $model,
        'proceso'=>$proceso,
        'modules'=>$modules,
		'permisionListRequired'=>$permisionListRequired,
        'addList'=>$addList
    ]) ?>

</div>
