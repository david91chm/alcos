<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\TypeUser */
$this->title = Yii::t('app', 'Crear Perfil de Usuario');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Type Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="type-user-create">

    <!--<h1><?= Html::encode($this->title) ?></h1>-->

    <?= $this->render('_form', [
        'model' => $model,
        'proceso'=>$proceso,
        'modules'=>$modules,
		'permisionListRequired'=>$permisionListRequired
    ]) ?>

</div>
