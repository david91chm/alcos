<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ProductoSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Productos';
$this->params['breadcrumbs'][] = $this->title;
/*$sql="SELECT codigo FROM alcos_producto WHERE clase_id!=9 limit 5";
$data = Yii::$app->db->createCommand($sql)->queryAll();
print json_encode($data);*/
?>

<div style="display: none">
    <?= yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="producto-index">
        <?php Pjax::begin(); ?>
    <div id="producto_content_wrapper" style="display:none; width:350px; max-width:350px;">
            <?php   yii\widgets\Pjax::begin(['id' => 'producto-search']) ?>
			<?php   echo $this->render('_search', ['model' => $searchModel]); ?>
            <?php   yii\widgets\Pjax::end();  ?>
	</div>


    <div style="font-size:2.5em;cursor: pointer">
		<div class="row">
			<div class="col-md-5">
				<h1><?= Html::encode($this->title) ?></h1>
			</div>
			<div class="col-md-7 text-right">
			<!--<i class="fas fa-file  text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo producto"></i>-->
			<!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['producto/reportexcel']); ?>" ></i-->
			<!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
			<div class="btn-group">
				<button type="button" class="btn btn-success text-warning btn-estilo list-group-item-default dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
				<i class="fas fa-search-plus"></i>  Buscar
				</button>
				<div class="dropdown-menu" style="padding:5px 8px; min-width: 380px; right:auto; left:0;">
					<?php  echo $this->render('_search', ['model' => $searchModel]); ?>
				</div>
			</div>
			<!--i class="fas fa-search-plus text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"></i-->
			<button class="btn btn-success text-info btn-orden btn-estilo"  title="Ordenar"><i class="fas fa-list-ul"></i> Ordenar</button>
			<!--button class="btn btn-success text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"><i class="fas fa-trash-alt"  ></i> Eliminar bloque</button>-->
			<a class="btn btn-success " href="<?= Url::to(["loadproducts"]) ?>" title="Cargar Datos desde SAI"> <i class="fas fa-refresh"  ></i> Cargar Datos desde SAI</a>	
			<a class="btn btn-success " href="<?= Url::to(["preciosinc"]) ?>" title="Cargar Datos desde SAI"> <i class="fas fa-refresh"  ></i> Actualizar precios</a>
			</div>
		</div>

       
		
		
    </div>

    <span data-url="<?= Url::to(['producto/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate"
         data-window="700,500"
         data-ref="producto"
         data-url="<?= Url::to(['producto/create']); ?>"
         data-update="<?= Url::to(['producto/update']); ?>"
         ></div>

    <div class="windowpdf"
         title="PDF"
         data-url="<?= Url::to(['producto/reportpdf']); ?>"
         style="display: none"></div>

    <div class="windowpdfid"
         title="PDF VIEW"
         data-url="<?= Url::to(['producto/viewpdf']); ?>"
         style="display: none"></div>

    <div class="windowdelete"
         title="Alerta!!!"
         data-url="<?= Url::to(['producto/suprimir']); ?>"
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque"
         title="Alerta!!!"
         data-url="<?= Url::to(['producto/suprimirbloque']); ?>"
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div>

    <div class="windowvista"
         data-window="0,0"
         title="Vista"
         data-url="<?= Url::to(['producto/view']); ?>"
         style="display: none"></div>

    <div class="windowordenar"
         title="Ordenar"
         data-window="0,0"
         data-url="<?= Url::to(['producto/orden']);  ?>"
         data-render="<?= Url::to(['producto/renderorden']); ?>"
         style="display: none"></div>

    <?php
	$sql="SELECT codigo FROM alcos_producto";
	$d=Yii::$app->db->createCommand($sql)->queryColumn();
	/*$data=implode("|",$d);
	$a = array_fill(0, count($d), '?');
	print '<pre>';
	//AAA1002,AAA1003,AAA1005,AAA1006,AAA1007,AAA1008,AAA1009,AAA1010,AAA1036,AAA1039,AAA1040,AAA1042,AAA1043,AAA2006,AAA2007,AAA2009,AAA2011,AAA2013,AAA2014,AAA2022,AAA2023,AAA2024,AAA2026,AAA2027,AAA2029,AAA3029,AAA3030,AAA3031,AAA4030,AAA4031,AAA4032,AAA4033,AAA4034,AAA4037,AAA5041,AAB1001,AAB1002,AAB1003,AAB1004,AAB2003,AAB2004,AAB2006,AAB2008,AAB2009,AAB2010,AAB2014,AAB3011,AAB3012,AAB3013,AAB3014,AAC1001,AAC1002,AAC3008,AAC3009,AAE1001,AAE1002,AAE1003,AAE1004,AAE1005,AAE1011,AAE1012,AAE2006,AAE2007,AAE2011,AAE4002,AAF2001,AAF2002,AAF2005,AAF2007,AAF2008,AAF2009,AAF2010,AAF2011,AAF2012,AAF2013,AAF2015,AAF2016,AAF2017,AAF2018,AAF2020,AAF2022,AAF2023,AAF2024,AAG1002,AAH1001,AAI1001,ABA1001,ABA1003,ABB1002,ABB1003,ABB1004,ABB1005,ABE1001,ABE1002,ABG1002,ACA2006,ACB3001,ACB3002,ACB3003,ACE2001,ACE3002,ACE3003,ANA0002,ANA0006,ANA0007,ANA0011,ANA0014,ANA0015,ANA0016,ANA0018,ANA0019,ANA0020,ANA0021,ANB0013,ANE0001,ANE0002,ANE0003,ANE0004,ANE0006,ANE0007,ANE0011,ANP0001,ANP0002,ANP0003,ANP0004,ANP0005,ANP0009,ANP0010,AOO0007,AXY2002
	print_r($data);
	print_r($a);
	print '</pre>';*/
	yii\widgets\Pjax::begin(['id' => 'producto-grid'])  ?>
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
            //'short_code',
			[
				'attribute'=>'codigo',
				'value'=>function($model){
					return $model->codigo;
				},
				'format'=>'raw'
			],
            'nombre',
            //'nombre_web',
            [
				'attribute'=>'receta',
				'value'=>function($model){
					return $model->receta?'<span class="ui-icon ui-icon-check"></span>':'';
				},
				'format'=>'raw',
			],
	      	[
			  'attribute'=>'nuevo',
			  'value'=>function($model){
			  	$src = $model->getDist($model->nuevo, 1);
			    return '<img src="'.$src.'" width="70">';
			  },
			  'format'=>'raw',
			],
            [
				'attribute'=>'muestra',
				'value'=>function($model){
					return $model->muestra?'<span class="ui-icon ui-icon-check"></span>':'';
				},
				'format'=>'raw',
			],
			[
				'attribute'=>'publicar',
				'value'=>function($model){
					return $model->publicar?'<span class="ui-icon ui-icon-check"></span>':'';
				},
				'format'=>'raw',
			],
            [
                'attribute'=>'clase_id',
                'value'=>function($model){
                    return $model->clase->nombre;
                }
            ],
            //'subclase_id',
            //'orden',
            //'muestra',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        //'<button title="Ver registro" class="btn-link btn-grid-action-ver" value="' . $data->id . '"><i class="fas fa-eye"></i></button> '
        . ''.Html::a('<i class="fas fa-eye"></i>', Url::to(['detail', 'id'=>$data->id])).' '
        . '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fas fa-edit text-info"></i></button> '
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
        //. '<button title="Generar pdf" class="btn-link btn-grid-action-pdf" value="' . $data->id . '"><i class="fas fa-file-pdf text-danger"></i></button> '
       // . '<button title="Generar Excel" class="btn-link btn-grid-action-excel" value="' . $data->id . '"><i class="fas fa-file-excel text-success"></i></button> '
        . '';
        }
        ]

        //['class' => 'yii\grid\ActionColumn'],
        ],
        ]); ?>
            <?php Pjax::end(); ?>
</div>

<?php $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#producto-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?=    $this->registerJs(
'
	$("#producto-search").on("pjax:end", function() {
		$.pjax.reload({container:"#producto-grid"});
	});
	$(\'[data-toggle="popover"]\').popover();
	$(\'[rel=popover]\').popover({
		html: true,
		"max-width": 350,
		width:350,
		content: function () {
			return $(\'#producto_content_wrapper\').html();
		}
	}).on("show.bs.popover", function () { $(this).data("bs.popover").tip().css("max-width", "380px"); });
	$(".dropdown-menu").click(function(e) {
		e.stopPropagation();
	});
'
    );
 ?>
 <?php  /* ?>
<pre>
<?php
$sql="SELECT doc_pdf FROM `alcos_producto`";
$count = 0;
$data1 = Yii::$app->db->createCommand($sql)->queryColumn();
$directorio = 'upload/docs';
$ficheros1  = scandir($directorio);
foreach ($ficheros1 as $fl) {
	if($fl!="." && $fl!=".."){
		if(!in_array($fl, $data1)){
			$count += 1;
			unlink('upload/docs/'.$fl);
			
		}
	}
}
print_r($ficheros1);
?>
</pre>
<?= $count*/ ?>