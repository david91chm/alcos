<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @ var $model app\models\Tipolugar */

$this->title = 'Create Tipolugar';
$this->params['breadcrumbs'][] = ['label' => 'Tipolugars', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tipolugar-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
