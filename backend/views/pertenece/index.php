<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\PerteneceSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
$this->title = 'Perteneces';
$this->params['breadcrumbs'][] = $this->title;
?>
<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>
<div class="pertenece-index">
        <?php Pjax::begin(); ?>
    <div id="pertenece_content_wrapper" style="display:none">
                    <?php   yii\widgets\Pjax::begin(['id' => 'pertenece-search']) ?>                <?php   echo $this->render('_search', ['model' => $searchModel]); ?>
            <?php   yii\widgets\Pjax::end();  ?>            </div>


    <div style="font-size:2.5em;cursor: pointer">
        <i><?= Html::encode($this->title) ?></i>
        <i class="fas fa-file  text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo pertenece"></i>
        <!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['pertenece/reportexcel']); ?>" ></i-->
        <!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
        <i class="fas fa-search-plus text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"></i>
        <!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
        <i class="fas fa-trash-alt text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"></i>
    </div>

    <span data-url="<?= Url::to(['pertenece/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,500" 
         data-ref="pertenece" 
         data-url="<?= Url::to(['pertenece/create']); ?>" 
         data-update="<?= Url::to(['pertenece/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['pertenece/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['pertenece/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['pertenece/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['pertenece/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['pertenece/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['pertenece/orden']);  ?>" 
         data-render="<?= Url::to(['pertenece/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'pertenece-grid'])  ?> 
            <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],

                    'producto_id',
            'sintomas_id',
            'orden',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->producto_id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
        . '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->producto_id . '" ><i class="fas fa-edit text-info"></i></button> '
        . '<button title="Ver registro" class="btn-link btn-grid-action-ver" value="' . $data->producto_id . '"><i class="fas fa-eye"></i></button> '
        //. '<button title="Generar pdf" class="btn-link btn-grid-action-pdf" value="' . $data->producto_id . '"><i class="fas fa-file-pdf text-danger"></i></button> '
       // . '<button title="Generar Excel" class="btn-link btn-grid-action-excel" value="' . $data->producto_id . '"><i class="fas fa-file-excel text-success"></i></button> '
        . '';
        }
        ]

        //['class' => 'yii\grid\ActionColumn'],
        ],
        ]); ?>
            <?php Pjax::end(); ?>
</div>

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#pertenece-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?><?=    $this->registerJs(
        '$("document").ready(function(){
            $("#pertenece-search").on("pjax:end", function() {
                $.pjax.reload({container:"#pertenece-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#pertenece_content_wrapper\').html();
                }
            });
    });'
    );
 ?>