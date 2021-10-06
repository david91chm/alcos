<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Comentarios */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Comentarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="comentarios-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
                'id',
            'pregunta:ntext',
            'respuesta:ntext',
            'fecharegistro',
            'user_idu',
            'orden',
            'comentarios_id',
            'token:ntext',
            'pushid',
            'producto_id',
            'medio',
    ],
    ]) ?>

</div>
