<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PedidoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Pedidos';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="pedido-index">
    <div class="row">
    	<div class="col-md-2">
    		<h1><?= Html::encode($this->title) ?></h1>
        </div>
        <!--i class="fas fa-file  text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo pedido"></i>
        <i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['pedido/reportexcel']); ?>" ></>
        <i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i>
        <i class="fas fa-search-plus text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"></i>
        <i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i>
        <i class="fas fa-trash-alt text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"></i>-->
        <div class="col-md-10">
        	<?php echo $this->render('_search', ['model' => $searchModel, 'unOptionList'=>$unOptionList]); ?>
        </div>
    </div>

    <span data-url="<?= Url::to(['pedido/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,350" 
         data-ref="pedido" 
         data-url="<?= Url::to(['pedido/create']); ?>" 
         data-update="<?= Url::to(['pedido/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['pedido/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['pedido/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['pedido/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['pedido/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['pedido/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['pedido/orden']);  ?>" 
         data-render="<?= Url::to(['pedido/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'pedido-grid'])  ?> 
		<?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        /*[
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],*/

			//'id',
            //'user.username',
            [
            	'attribute'=>'codigo_transac',
            	'value'=>function($model){
            		$pago = $model->getStatusPay();
            		if($pago!==null && $pago->estado==1 && $model->codigo_transac==""){
            			return Html::a('Pendiente', ['view', 'id'=>$model->id]);
            		}
            		return $model->codigo_transac;
            	},
            	'format'=>'raw'
            ],
        	'fecha_pedido',
        	[
        		'label'=>'Total',
        		'value'=>function($model){
        			$tt = $model->getTotal($model->id);
        			return '<b>Bs.</b><span style="float: right;">'.number_format($tt, 2, ',', '.').'</span>';
        		},
        		'format'=>'raw'
        	],
        	[
        		'label'=>'Cod. Cliente',
        		'value'=>function($model){
        			return $model->user->otros;
        		}
        	],
			[
				'label'=>'Cliente',
				'value'=>function($model){
					return $model->user->persona->razon_social;
				}
			],
            //'pedido_id',
            //'codigo',
            [
				'attribute' => 'estado',
				'value' => function($model) {
					return $model->getStatus(true);
				},
				'format'=>'raw'
			],
            //'para_fecha',
            //'fecha_entrega',            
            //'zona_id',
            //'ciudad_id',
            //'direccion',
            //'direccion2',
            //'orden',
            //'medio',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        $pago = $data->getStatusPay();
        $btn = '';
        if($pago===null || $pago->estado==0){
        	$btn = '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> ';
        }
        $a = '';
        	/*if($data->codigo_transac)
        		$a .= '<i class="fa fa-times-circle-o anular" title="Anular" data-href="'.Url::to(['anular', 'id'=>$data->id ]).'" style="color: #f00;"></i> ';
        	/*if($data->estado == 0)
        		$a .= '<i class="fa fa-dot-circle-o aprobar" title="Aprobar" data-href="'.Url::to(['aprobar', 'id'=>$data->id ]).'" style="color: #ccc;"></i> ';*/
        return ''
        //. '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fas fa-edit text-info"></i></button> '
		// . '<button title="Ver registro" class="btn-link btn-grid-action-ver" value="' . $data->id . '"><i class="fas fa-eye"></i></button> '
        //. '<button title="Generar pdf" class="btn-link btn-grid-action-pdf" value="' . $data->id . '"><i class="fas fa-file-pdf text-danger"></i></button> '
		// . '<button title="Generar Excel" class="btn-link btn-grid-action-excel" value="' . $data->id . '"><i class="fas fa-file-excel text-success"></i></button> '
		. Html::a('<i class="fas fa-eye"></i>', ['view', 'id'=>$data->id ], ['title'=>'Detalle']).' '
		. $a
		. $btn
        . '';
        }
        ]

        //['class' => 'yii\grid\ActionColumn'],
        ],
        ]); ?>
            <?php Pjax::end(); ?>
</div>
<div id="winOption"></div>
<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#pedido-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?=    $this->registerJs(
        '$("#pedido-search").on("pjax:end", function() {
                $.pjax.reload({container:"#pedido-grid"});
        });
        $("#pedidosearch-fini").datepicker({
			dateFormat:"yy-mm-dd"
		});
		$("#pedidosearch-ffin").datepicker({
			dateFormat:"yy-mm-dd"
		});
		$(document).on("click", ".aprobar", function(event){
			$("#winOption").load($(this).data("href"));
			$("#winOption").dialog({
				modal:true,
				width: 400,
				height: 250,
				title: "Aprobar"
			});
		});
		$(document).on("click", ".anular", function(event){
			$("#winOption").load($(this).data("href"));
			$("#winOption").dialog({
				modal:true,
				width: 400,
				height: 250,
				title: "Anular"
			});
		});
		$(document).on("click", "#btnCancelar", function(){
			$("#winOption").html("");
			$("#winOption").dialog("close");
		});
		$(document).on("submit", "#option-form", function(){
			$(this).find("#btnOk").prop("disabled", true);
			var elm=$(this);
			var action=elm.attr("action");
			$.ajax({
				url:action,
				type:"POST",
				contentType:false,
				//data:data,
				data: new FormData( this ),
				processData:false,
				cache:false,
				success : function(d) {
					$.pjax.reload({container: "#pedido-grid"});
					$("#winOption").html(d);
					setTimeout(function(){
						$("#winOption").dialog("close");
					}, 3000);
				},
			});
			return false;
		});
    	'
    );
 ?>