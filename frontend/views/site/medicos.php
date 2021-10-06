<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
$this->title = 'Lista de Médicos';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('
	//$("#list_farmacias-grid").yiiGridView("applyFilter");
	$("#deptos").change(function(){
		var data={};
		if($("#especialidad").val()!="")
			data["ides"]=$("#especialidad").val();
		data["idp"]=$(this).val();
		$.pjax.reload({container:"#list_farmacias-grid", url:"'.Url::to(["/site/medicos"]).'", data:data});
	});
	$("#especialidad").change(function(){
		var data={};
		if($("#deptos").val()!="")
			data["idp"]=$("#deptos").val();
		data["ides"]=$(this).val();
		$.pjax.reload({container:"#list_farmacias-grid", url:"'.Url::to(["/site/medicos"]).'", data:data});
	});
	', yii\web\View::POS_READY,
    'my-button-handler'
);

$options = yii\helpers\ArrayHelper::map($unidadnegocio, 'id', 'name');
$optionsEspecialidad=yii\helpers\ArrayHelper::map($especialidades, 'id', 'especialidad');
?>

  <div class="section primary-section" id="contact">
  <div class="container">
	<div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
		<h2>CLUB MEDIALCOS</h2>
		<p>Grupo Alcos S.A. le facilita información de los mejores médicos especialistas.</p>
	</div>
<div class="row">
	<div class="col-md-12">
		<div class="row">
			<div class="col-md-12">
				<p>Seleccione su ciudad: </p>
				<?= Html::dropDownList('deptos', "", $options, ['class'=>'form-control', 'style'=>'width:250px; display: inline-block;', 'id'=>'deptos', 'prompt'=>'Seleccione'])?>
				<?= Html::dropDownList('especialidad', '', $optionsEspecialidad, ['class'=>'form-control', 'style'=>'width:250px; display: inline-block;', 'id'=>'especialidad', 'prompt'=>'Seleccione'])?><br/><br/>
			</div>

			<div class="col-md-12 table-responsive" style="overflow-y: hidden;">
			<?php yii\widgets\Pjax::begin(['id' => 'list_farmacias-grid'])  ?>
            <?= \yii\grid\GridView::widget([
				'dataProvider' => $dataProvider,
				'tableOptions'=>['class'=>'table table-striped table-bordered', 'style'=>'max-width: 100%;'],
				//'filterModel' => $searchModel,
				'columns' => [
					//'first_name',
					[
						'attribute'=>'razon_social',
						'label'=>'Nombre',
						'value'=>function($model){
						return '<span class="map_position" data-lat="'.$model->latitud.'" data-lng="'.$model->longitud.'">'.($model->razon_social).'</span>';
						},
						'format'=>'raw'
					],
					'address',
					'phone_of',
					[
						'header'=>'Especialidad',
						'value'=>function($model){
							return $model->getEspecialidades($model->idp);
						}
					],
				],
			]); ?>
            <?php yii\widgets\Pjax::end(); ?>
			</div>
		</div>
	</div>
</div>

</div>
</div>
