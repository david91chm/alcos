<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\AtributosSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Atributos';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="atributos-index">
        <?php Pjax::begin(); ?>
	    <div id="atributos_content_wrapper" style="display: none">
			<?php echo $this->render('_search', ['model' => $searchModel]); ?>
		</div>


    <div style="font-size:2.5em;cursor: pointer">
		<div class="row">
			<div class="col-md-5">
			<h1><?= Html::encode($this->title) ?></h1>
			</div>
			<div class="col-md-7 text-right">
				 <button class="btn btn-success text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo atributos"><i class="fas fa-file "></i> Nuevo atributo</button>
				<!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['atributos/reportexcel']); ?>" ></i-->
				<!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
				<!--button class="btn btn-success text-warning btn-estilo list-group-item-default" id="btnSearch" data-placement="bottom" data-original-title="Buscador"  title="Buscador"><i class="fas fa-search-plus"></i> Buscador</button-->
				<!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
				<!--button class="btn btn-danger text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"><i class="fas fa-trash-alt"></i> Eliminar bloque</button>-->
			</div>
		</div>
        
       
    </div>

    <span data-url="<?= Url::to(['atributos/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,500" 
         data-ref="atributos" 
         data-url="<?= Url::to(['atributos/create']); ?>" 
         data-update="<?= Url::to(['atributos/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['atributos/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['atributos/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['atributos/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['atributos/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['atributos/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['atributos/orden']);  ?>" 
         data-render="<?= Url::to(['atributos/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'atributos-grid'])  ?> 
            <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],

                    //'id',
            'titulo',
            /*[
                'attribute'=>'atributo_id',
                'value'=>function($model){
                    return $model->atributo_id?$model->atributo->titulo : '';
                }
            ],*/
            //'orden',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
        . '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fas fa-edit text-info"></i></button> '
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

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?><?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#atributos-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?= $this->registerJs(
        '
	$("#atributos-search").on("pjax:end", function() {
		$.pjax.reload({container:"#atributos-grid"});
	});
	//$(\'[data-toggle="popover"]\').popover();
	$(\'#btnSearch\').popover({
		
		content: function () {
			alert($(\'#atributos_content_wrapper\').html());
			/*return $(\'#atributos_content_wrapper\').html();
			var content = $(this).attr("data-popover-content");*/
			return $("#atributos_content_wrapper").html();
		},
		html: true,
	});
		/*$(\'[data-toggle=popover][data-popover-contenr]\').popover({
	        html : true,
	        content: function() {
	          return $(\'#w1\').html();
	        }
	    });*/
    ');
 ?>