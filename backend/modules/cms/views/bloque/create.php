<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Bloque */

$this->title = Yii::t('app', 'Crear Bloque');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Bloques'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="bloque-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render("form_".$_form, [
        'model' => $model, 'widgetId'=>$widgetId
    ]) ?>

</div>
