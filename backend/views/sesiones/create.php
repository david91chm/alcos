<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @ var $model app\models\Sesiones */

$this->title = 'Create Sesiones';
$this->params['breadcrumbs'][] = ['label' => 'Sesiones', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="sesiones-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
