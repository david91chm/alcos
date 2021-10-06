<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Especialidad */

$this->title = 'Create Especialidad';
$this->params['breadcrumbs'][] = ['label' => 'Especialidads', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="especialidad-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
