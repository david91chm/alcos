<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/*$this->title = "Usuario: ".$model->nombres." ".$model->apellidos;
$this->params['breadcrumbs'][] = $this->title;*/

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user\models\UsuarioSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Permisos de Usuario');
$this->params['breadcrumbs'][] = ['label' => 'Usuarios', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('
	$(".access_row").change(function(){
		$("#dmc_save_acs").removeAttr("disabled");
		if($(this).is(":checked")){
			$(this).parent().find("input:checkbox").prop("checked", true);
		}
		else{
			$(this).parent().find("input:checkbox").prop("checked", false);
		}
	});
    $("#dmc_save_acs").click(function(){
		var listAcs={};
		$(".access_row").each(function(ind, elm){
			//listAcs[ind];
			if($(elm).is(":checked"))
				listAcs.push($(this).val());
		});
		//console.log(listAcs);
	});
    $(".access_cat").click(function(){
		$("#dmc_save_acs").removeAttr("disabled");
		if($(this).is(":checked")){
			$(this).parent().parent().parent().find(">input:checkbox").prop("checked", true);
		}
		else{
			var alls=0;
			$(this).parent().siblings().each(function(ind, elm) {
				//alert("El checkbox con valor " + $(this).find("input:checked") + " está seleccionado");
				if($(elm).find("input:checkbox").is(":checked"))
					alls=alls+1;
			});
			//alert(alls);
			if(alls==0)
				$(this).parent().parent().parent().find("input:checkbox").prop("checked", false);
		}
		//console.log(listAcs);
	});
    ', yii\web\View::POS_READY,
    'my-button-handler'
);
?>
<?php

/* @var $this yii\web\View */
/* @ var $model app\models\Usuario */
?>
<h1><?= Html::encode($this->title) ?></h1>
<div class="usuario-view row">
    <!--<h1><?= Html::encode($this->title) ?></h1>
    <p>
        <?= Html::a('Update', ['update', 'id' => $model->idu], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->idu], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>-->
	<div class="col-md-4">
		<div class="panel panel-primary">
			<div class="panel-heading"><h3 style="margin:0;">Datos del Usuario</h3></div>
			<div class="panel-body" style="padding: 0px;">
				<?= DetailView::widget([
					'model' => $model,
					'options'=>['class'=>'table'],
					'attributes' => [
						//'idu',
						'username',
						//'apellidos',
						[
							'attribute'=>'tipo_user',
							'value'=>function($model){
								$tipo=backend\modules\user\models\TypeUser::findOne($model->tipo_user);
								return $tipo->name_tipo_user." ";
							}
						],
						[
							'attribute'=>'status',
							'value'=>function($model){
								return $model->status?"Activado":"Desactivado";
							}
						],
					],
				]) ?>				
			</div>
		</div>
	</div>
	<div class="col-md-8">
		<div class="panel panel-primary">
			<div class="panel-heading"><h3 style="margin:0;">Permisos</h3></div>
			<div class="panel-body">
				<?php $form = \yii\widgets\ActiveForm::begin(); ?>
				<div class="dmc_controllers row" style="list-style:none;">
					<?php foreach($listController as $controller=>$actions){ $ctl=$model->getPermision($model->idu, $controller); ?>
					<div class="col-md-4">
						<input type="checkbox" class="access_row" id="<?= $controller ?>" name="permision_access_cl[]" <?= $ctl?'checked':''?>/> <label for="<?= $controller ?>"><?= ucfirst($controller) ?></label>
						<div style="padding-left:20px;">
							<?php foreach($actions as $action){ ?>
							<div>
								<input type="checkbox" class="access_cat" id="<?= $controller."_".$action ?>" name="permision_access[<?= $controller ?>][<?= $action ?>]" <?= stripos($ctl['actions'], $action)!==false?'checked':''?>/> <label for="<?= $controller."_".$action ?>" style="font-weight:normal;"><?= ucfirst($action) ?></label>
							</div>
							<?php } ?>
						</div>
					</div>
					<?php }?>
					<div class="form-group col-md-12">
						<?= Html::submitButton('Guardar Cambios', ['id' => 'dmc_save_acs', 'class' =>'btn btn-primary', 'disabled'=>'disabled', 'name'=>'submit']) ?>
					</div>
				</div>
				<?php \yii\widgets\ActiveForm::end(); ?>
			</div>
		</div>
	</div>
</div>