<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\ClaseSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Clases';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>




<div class="clase-index">
        <?php Pjax::begin(); ?>
    <div id="clase_content_wrapper" style="display:none">
                    <?php   yii\widgets\Pjax::begin(['id' => 'clase-search']) ?>                
                        <?php   echo $this->render('_search', ['model' => $searchModel]); ?>
            <?php   yii\widgets\Pjax::end();  ?>            </div>


    <div style="font-size:2.5em;cursor: pointer">
        <?php 
         if($o === 1){
           $titulo = "Clases";  
           $urlclase = Url::to(['clase/create']);
         }else{
           $titulo = "Sub Clases ";
           $urlclase = Url::to(['clase/createsub']);
         }
         ?>
		 <div class="row">
			<div class="col-md-5">
			 <h1><?= Html::encode($titulo) ?></h1>
			</div>
			<div class="col-md-7 text-right">
				<button class="btn btn-success text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo clase"><i class="fas fa-file"></i> Nuevo</button>
				<!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['clase/reportexcel']); ?>" ></i-->
				<!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
				<!--button class="btn btn-success text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"><i class="fas fa-search-plus"></i> Buscador</button-->
				<!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
				<!--button class="btn btn-danger text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"><i class="fas fa-trash-alt"></i> Eliminar bloque</button>-->
			</div>
		</div>
       
        
    </div>

    <span data-url="<?= Url::to(['clase/reportexcelid']); ?>" id="reportid"></span>
    
    <div class="windowcreate" 
         data-window="800,500" 
         data-ref="clase" 
         data-url="<?=  $urlclase; ?>" 
         data-update="<?= Url::to(['clase/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['clase/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['clase/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['clase/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['clase/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['clase/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['clase/orden']);  ?>" 
         data-render="<?= Url::to(['clase/renderorden']); ?>" 
         style="display: none"></div>
         <?php 
         if($o === 1){
             $rr = [
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],

            //        'id',
            'nombre',
            'descripcion:ntext',
            //'clase_id',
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
        ];
                
         }else{
             $rr = [
             
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],

            //        'id',
            'nombre',
            'descripcion:ntext',
			[
				'attribute'=>'clase_id',
				'value'=>function($model){
					return $model->clase->nombre;
				}
			],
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
        ];
        
        
         }
         ?>
    <?php  yii\widgets\Pjax::begin(['id' => 'clase-grid'])  ?> 
            <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'columns' => $rr,
        ]); ?>
            <?php Pjax::end(); ?>
</div>

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?><?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#clase-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?=    $this->registerJs(
        '$("document").ready(function(){
            $("#clase-search").on("pjax:end", function() {
                $.pjax.reload({container:"#clase-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#clase_content_wrapper\').html();
                }
            });
    });'
    );
 ?>