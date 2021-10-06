<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Pedido */

$this->title = 'Crédito';
$this->params['breadcrumbs'][] = ['label' => 'Pedidos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$montoF = isset($infoclient->lcmlcmapr)?$infoclient->lcmlcmapr:0;
$montoA = isset($infoclient->lcmlcmutb)?$infoclient->lcmlcmutb:0;
$creditDisponible=$montoF-$montoA;
?>
<div class="pedido-view">
    <h1><?= Html::encode('Crédito ') ?></h1>
    <?= DetailView::widget([
    'model' => $infoclient,
    'attributes' => [
            //'id',
            [
				'label'=>'Crédito:',
				'value'=> isset($infoclient->lcmlcmapr)?$infoclient->lcmlcmapr:'-'
			],
            [
				'label'=>'Débito:',
				'value'=> isset($infoclient->lcmlcmutb)?$infoclient->lcmlcmutb:'-'
			],
            [
				'label'=>'Crédito Disponible:',
				'value'=> $creditDisponible
			],
            [
				'label'=>'Fecha Inicio:',
				'value'=> isset($infoclient->lcmlcfini)?$infoclient->lcmlcfini:'-'
			],
            [
				'label'=>'Fecha Expiración:',
				'value'=> isset($infoclient->lcmlcfven)?$infoclient->lcmlcfven:'-'
			],
    ],
    ]) ?>
</div>
<br/>