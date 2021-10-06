<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @v ar $model app\models\Notificaciones */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Notificaciones', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="notificaciones-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'orden',
            'titulo',
            'descripcion:ntext',
            'imagen',
            'token:ntext',
            'keytool:ntext',
            'fecha',
    ],
    ]) ?>

</div>
