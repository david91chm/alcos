<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\modules\user\models\User */

$this->title = "Mi perfil";
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Users'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="user-view">
	<div class="col-md-12">
		<h1><?= Html::encode($this->title) ?></h1>
	</div>

    <!--<p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->idu], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->idu], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>-->
	<div class="col-md-4">
		<div class="panel panel-primary">
			<div class="panel-heading"><h3 style="margin:0;">Datos del Usuario</h3></div>
			<div class="panel-body">
				<div class="" style="padding: 8px;">
					<label>Nombre Usuario:</label>
					<p style="background:#efefef; padding:10px;"><?= $model->username ?></p>
					<label>Perfil de Usuario:</label>
					<p style="background:#efefef; padding:10px;"><?= $model->tipoUser->name_tipo_user ?>&nbsp;</p>
					<label>Estado:</label>
					<p style="background:#efefef; padding:10px;"><?= $model->status?"Activado":"Desactivado" ?>&nbsp;</p>
					
					<p style="background:#efefef; padding:10px; text-align:justify;">
						<?= Html::a('Cambiar Datos', ['/user/usuario/changepwd'], ['class' => 'btn btn-primary']) ?>
					</p>
				</div>
				
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<div class="panel panel-primary">
			<div class="panel-heading">
				<h3 style="margin:0;">Datos personales</h3>
			</div>
			<div class="panel-body">
				<?php
				$userInfo = $model->persona;
				?>
				<div class="" style="padding: 8px;">
					<label>Nombres y Apellidos:</label>
					<p style="background:#efefef; padding:10px;"><?= $userInfo->first_name ?></p>
					<label>Correo Electrónico(Adicional):</label>
					<p style="background:#efefef; padding:10px;"><?= $userInfo->email ?>&nbsp;</p>
					<label>Teléfono:</label>
					<p style="background:#efefef; padding:10px;"><?= $userInfo->phone ?>&nbsp;</p>
					<label>Celular:</label>
					<p style="background:#efefef; padding:10px;"><?= $userInfo->phone_mobile ?>&nbsp;</p>
					<label>Dirección:</label>
					<p style="background:#efefef; padding:10px;"><?= $userInfo->address ?>&nbsp;</p>
					<p style="background:#efefef; padding:10px; text-align:justify;">
						<?= Html::a('Cambiar Datos', ['/user/usuario/change'], ['class' => 'btn btn-primary']) ?>
					</p>
				</div>
				<?php ?>
			</div>
		</div>
	</div>
</div>
