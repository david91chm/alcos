<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Bloque */

$this->title = Yii::t('app', 'Modificar', [
    'modelClass' => 'Bloque',
]) . " " . $model->titulo_bloque;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Bloques'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->idbq, 'url' => ['view', 'id' => $model->idbq]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Modificar');
$listWidgets=Yii::$app->params["listWidgets"];
?>
<div class="bloque-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('form_'.$_form, [
        'model' => $model, 'widgetId'=>$widgetId
    ]) ?>

</div>
