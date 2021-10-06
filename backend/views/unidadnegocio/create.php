<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model backend\models\Unidadnegocio */

$this->title = 'Create Unidadnegocio';
$this->params['breadcrumbs'][] = ['label' => 'Unidadnegocios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="unidadnegocio-create">


    <?= $this->render('_form', [
    'model' => $model,
    ]) ?>

</div>
