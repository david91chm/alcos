<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Clase */

$this->title = 'Create Clase';
$this->params['breadcrumbs'][] = ['label' => 'Clases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="clase-create">


    <?= $this->render('_form', [
    'model' => $model,
        'ex' => $ex
    ]) ?>

</div>
