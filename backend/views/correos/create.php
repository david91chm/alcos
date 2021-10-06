<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* $model app\models\Correos */

$this->title = 'Create Correos';
$this->params['breadcrumbs'][] = ['label' => 'Correos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="correos-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
