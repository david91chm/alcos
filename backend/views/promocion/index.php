<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PromocionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Promociones';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="promocion-index">
        <?php Pjax::begin(); ?>
    <div id="promocion_content_wrapper" style="display:none">
	</div>


    <div style="">
		<div class="row">
			<div class="col-md-4">
				<h1><?= Html::encode($this->title) ?></h1>
			</div>
			<div class="col-md-8">
				<?php echo $this->render('_search', ['model' => $searchModel]); ?>
				
				<!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['promocion/reportexcel']); ?>" ></i-->
				<!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
				<!--button class="btn btn-success text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"><i class="fas fa-search-plus"></i> Buscador</button-->
				<!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
				<!--button class="btn btn-danger text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"><i class="fas fa-trash-alt"> Eliminar bloque</i> </button-->
			</div>
		</div>
        
        
    </div>

    <span data-url="<?= Url::to(['promocion/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,500" 
         data-ref="promocion" 
         data-url="<?= Url::to(['promocion/create']); ?>" 
         data-update="<?= Url::to(['promocion/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['promocion/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['promocion/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['promocion/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['promocion/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['promocion/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['promocion/orden']);  ?>" 
         data-render="<?= Url::to(['promocion/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'promocion-grid'])  ?> 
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
            'titulo',
        	//'mensaje',
        	[
        		'attribute'=>'tipoCondicion',
        		'value'=>function($model) {
        			return $model->getTipoCondicion($model->tipoCondicion);
        		}
        	], 
            //'descripcion:ntext',
            //'estado',
            'fIni',
            'fFin',
            [
            	'attribute'=>'estado',
            	'value'=>function($model){
            		$t = '';
            		$d = Date("Y-m-d H:i:s");
            		if($d>=$model->fIni && $d<=$model->fFin)
            			$t = 1;
            		else
            			$t = 0;
            		if($t==1 && $model->estado==1)
            			return '<i class="fa fa-check-circle" style="color:#09b350; font-size:25px;" title="Activo"></i>';
            		elseif ($t==0 && $model->estado==1)
            			return '<i class="fa fa-check-circle" style="color:#bbf2d2; font-size:25px;" title="Activo"></i>';
            		return '';
            		//return $model->estado==1?'<i class="fa fa-check-circle" style="color:#09b350; font-size:25px;" title="Activo"></i>':'';
            	},
            	'format'=>'raw'
        	],
            //'tipoCondicion',
            //'aplicativo',
            //'tipoValor',
            //'valorMin',
            //'valorMax',
            //'productosPromo:ntext',
            //'tipoPremio',
            //'ptjDnto',
            //'nombreProducto',
            //'banner',
            //'productoRegalo',
            //'cantidad',
            //'productoSeleccionados:ntext',
            //'orden',
            //'unidadNegocioId',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
        //. '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ></button> '
        . Html::a('<i class="fas fa-edit text-info"></i>', ['update', 'id'=>$data->id])
        //. '<button title="Ver registro" class="btn-link btn-grid-action-ver" value="' . $data->id . '"><i class="fas fa-eye"></i></button> '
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

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#promocion-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?= $this->registerJs(
        '$("document").ready(function(){
            $("#promocion-search").on("pjax:end", function() {
                $.pjax.reload({container:"#promocion-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#promocion_content_wrapper\').html();
                }
            });
    });'
    );
 ?>