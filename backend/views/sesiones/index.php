<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @ var $searchModel app\models\search\SesionesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$d = new \DateTime;
$fmt = 'Y-m-d H:i:s';
$this->title = 'Sesiones';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="sesiones-index">
        <?php Pjax::begin(); ?>
    <div id="sesiones_content_wrapper" style="display:none">
                    <?php   yii\widgets\Pjax::begin(['id' => 'sesiones-search']) ?>                <?php   echo $this->render('_search', ['model' => $searchModel]); ?>
            <?php   yii\widgets\Pjax::end();  ?>            </div>


    <div style="font-size:2.5em;cursor: pointer">
        <i><?= Html::encode($this->title) ?></i>
        <!-- class="fas fa-file  text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo sesiones"></i-->
        <!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['sesiones/reportexcel']); ?>" ></i-->
        <!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
        <!--i class="fas fa-search-plus text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"></i-->
        <!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
        <i class="fas fa-trash-alt text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"></i>
    </div>

    <span data-url="<?= Url::to(['sesiones/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,500" 
         data-ref="sesiones" 
         data-url="<?= Url::to(['sesiones/create']); ?>" 
         data-update="<?= Url::to(['sesiones/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['sesiones/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['sesiones/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['sesiones/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['sesiones/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['sesiones/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['sesiones/orden']);  ?>" 
         data-render="<?= Url::to(['sesiones/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php yii\widgets\Pjax::begin(['id' => 'sesiones-grid'])  ?> 
            <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],

              //      'id',
            //'orden',
            [
            	'attribute' => 'iduser',
            	'value' => function($model){
            		return $model->user->username;
            	}
            ],
            [
            	'attribute'=>'horainicio',
            	'value' => function($model) use ($d, $fmt){
            		$f = $d->createFromFormat($fmt, $model->horainicio);
            		return $f->format('d/m/Y H:i:s');
            	}
            ],
           // 'horacierre',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
       // . '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fas fa-edit text-info"></i></button> '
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

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?><?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#sesiones-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?><?=    $this->registerJs(
        '$("document").ready(function(){
            $("#sesiones-search").on("pjax:end", function() {
                $.pjax.reload({container:"#sesiones-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#sesiones_content_wrapper\').html();
                }
            });
    });'
    );
 ?>