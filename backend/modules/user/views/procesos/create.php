<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\Procesos */

$this->title = 'Create Procesos';
$this->params['breadcrumbs'][] = ['label' => 'Procesos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="procesos-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
