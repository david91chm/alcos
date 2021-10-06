<?php
use yii\helpers\Html;
use yii\helpers\Url;
?>
<div class="thumbnail">
	<img src="<?= Yii::$app->request->baseUrl."/media/banner/".$model->imagen_path ?>" alt="...">
	<div class="card-body">
		<p class="card-text"><?= $model->titulo ?></p>
		<div class="d-flex justify-content-between align-items-center">
			<div class="btn-group">
				<?= Html::button('<i class="fa fa-edit"></i> Editar', ['class'=>'link_update btn btn-sm btn-primary', 'value'=>Url::to(['update', 'id'=>$model->id])]) ?>
				<?= Html::button('<i class="fa fa-trash"></i> Eliminar', ['class'=>'link_delete btn btn-sm btn-danger', 'value'=>Url::to(['delete', 'id'=>$model->id])]) ?>
			</div>
		</div>
	</div>
</div>
