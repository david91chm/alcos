<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\CobrosSeach */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Cobranzas';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="cobros-index">
        <?php Pjax::begin(); ?>
    <div id="cobros_content_wrapper" style="display:none">
    </div>


    <div>
    	<div class="row">
			<div class="col-md-3">
			 	<h1><?= Html::encode($this->title) ?></h1>
			</div>
			<div class="col-md-9">
				<?php echo $this->render('_search', ['model' => $searchModel, 'unOptionList'=>$unOptionList]); ?>
				<!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['clase/reportexcel']); ?>" ></i-->
				<!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
				<!--button class="btn btn-success text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"><i class="fas fa-search-plus"></i> Buscador</button-->
				<!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
			</div>
		</div>
    </div>

    <span data-url="<?= Url::to(['cobros/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,500" 
         data-ref="cobros" 
         data-url="<?= Url::to(['cobros/create']); ?>" 
         data-update="<?= Url::to(['cobros/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['cobros/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['cobros/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['cobros/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['cobros/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['cobros/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['cobros/orden']);  ?>" 
         data-render="<?= Url::to(['cobros/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'cobros-grid'])  ?> 
	<?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
	        [
		        'class' => 'yii\grid\CheckboxColumn',
		    	'checkboxOptions' => ['class' => 'xkmlosuk']
	        ],
	        //'id',
        	[
        		'attribute'=>'codigoTransac',
        		'label'=>'Cod.Trans.',
        		'value'=>function($model){
	        		$pago = $model->getStatusPay();
	        		if($pago!==null && $pago->estado==1 && $model->codigoTransac==""){
	        			return Html::a('Pendiente', ['view', 'id'=>$model->id]);
	        		}
	        		return $model->codigoTransac;
        		},
        		'format'=>'raw'
			],
	        'fechaPago',
	        [
	        	'attribute'=>'montoPago',
	        	'label'=>'Total',
	        	'value'=>function($model) {
	        		$tt = $model->getTotal();
	        		return '<b>Bs.</b><span style="float: right;">'.number_format($tt, 2, ',', '.').'</span>';
	        	},
	        	'format'=>'raw'
	        ],
	        [
	        	'header'=>'Nro. Ctas.',
	        	'value'=>function($model) {
	        		return $model->getNroCtas();
	        	}
	        ],
	        [
	        	'attribute'=>'user_id',
	        	'value'=>function($model){
	        		return $model->client->otros;
	        	}
	        ],
	        [
	        	'attribute'=>'user_id',
	        	'value'=>function($model){
	        		return $model->client->persona->first_name;
	        	}
	        ],
	        //'nroAutoriz',
	        //'tipoTjt',
	        //'nroTjt',
	        //'codigoTransac',
	        //'orden',
	        [
	           	'attribute'=>'estado',
	           	'value'=>function($model){
	           		return $model->getStatus(true);
	           	},
	           	'format'=>'html'
	        ],
			[
				'attribute' => 'Acciones',
		       	'format' => 'raw',
		       	'value' => function($data) {
		       		$pago = $data->getStatusPay();
		       		$btn = '';
		       		if($pago===null || $pago->estado==0){
		       			$btn = '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> ';
		       		}
		       		return ''
		       		.  Html::a('<i class="fa fa-eye"></i>', ['view', 'id'=>$data->id])
		       		//. '<button title="Generar pdf" class="btn-link btn-grid-action-pdf" value="' . $data->id . '"><i class="fas fa-file-pdf text-danger"></i></button> '
		       		// . '<button title="Generar Excel" class="btn-link btn-grid-action-excel" value="' . $data->id . '"><i class="fas fa-file-excel text-success"></i></button> '
		       		. ' '.$btn;
		       	}
		       ]

        	//['class' => 'yii\grid\ActionColumn'],
        	],
        ]); ?>
        <?php Pjax::end(); ?>
</div>

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#cobros-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?= $this->registerJs(
        '$("#cobros-search").on("pjax:end", function() {
         	$.pjax.reload({container:"#cobros-grid"});
       	});
        $("#cobrosseach-fini").datepicker({
			dateFormat:"yy-mm-dd"
		});
		$("#cobrosseach-ffin").datepicker({
			dateFormat:"yy-mm-dd"
		});'
    );
 ?>