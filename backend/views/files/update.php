<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Files */

$this->title = 'Update Files: {nameAttribute}';
$this->params['breadcrumbs'][] = ['label' => 'Files', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="files-update">



    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
