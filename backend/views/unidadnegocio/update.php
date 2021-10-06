<?php
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\models\Unidadnegocio */

$this->title = 'Update Unidadnegocio: {nameAttribute}';
$this->params ['breadcrumbs'] [] = [ 
		'label' => 'Unidadnegocios',
		'url' => [ 
				'index'
		]
];
$this->params ['breadcrumbs'] [] = [ 
		'label' => $model->id,
		'url' => [ 
				'view',
				'id' => $model->id
		]
];
$this->params ['breadcrumbs'] [] = 'Update';
?>
<div class="unidadnegocio-update">
    <?=$this->render ( '_form', [ 'model' => $model, 'listStock'=>$listStock, 'listVend'=>$listVend] )?>
</div>
