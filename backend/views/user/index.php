<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\UserSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Users');
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="user-index">
        <?php Pjax::begin(); ?>
    <div id="user_content_wrapper" style="display:none">
                    <?php   yii\widgets\Pjax::begin(['id' => 'user-search']) ?>                <?php   echo $this->render('_search', ['model' => $searchModel]); ?>
            <?php   yii\widgets\Pjax::end();  ?>            </div>


    <div style="font-size:2.5em;cursor: pointer">
        <i><?= Html::encode($this->title) ?></i>
        <i class="fas fa-file  text-info btn-estilo btn-crear" data-ref="productos" title="Nuevo user"></i>
        <!--i class="fas fa-file-excel text-success btn-estilo btn-excel" title="Generar excel"  data-url="<?= Url::to(['user/reportexcel']); ?>" ></i-->
        <!--i class="far fa-file-pdf text-danger btn-estilo btn-pdf"  title="Generar PDF"></i-->
        <i class="fas fa-search-plus text-warning btn-estilo list-group-item-default" rel="popover" data-content="" data-original-title="Buscador"  title="Buscador"></i>
        <!--i class="fas fa-list-ul text-info btn-orden btn-estilo"  title="Ordenar"></i-->
        <i class="fas fa-trash-alt text-danger btn-eliminarbloque btn-estilo" title="Eliminar bloque"></i>
    </div>

    <span data-url="<?= Url::to(['user/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowcreate" 
         data-window="500,500" 
         data-ref="user" 
         data-url="<?= Url::to(['user/create']); ?>" 
         data-update="<?= Url::to(['user/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['user/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['user/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['user/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['user/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['user/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['user/orden']);  ?>" 
         data-render="<?= Url::to(['user/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'user-grid'])  ?> 
            <?= GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],

                    'id',
            'username',
            'auth_key',
            'password_hash',
            'password_reset_token',
            //'email:email',
            //'status',
            //'created_at',
            //'updated_at',
            //'nombre',
            //'apellido',
            //'orden',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
        . '<button title="Editar registro" class="btn-link btn-grid-action-edit" value="' . $data->id . '" ><i class="fas fa-edit text-info"></i></button> '
        . '<button title="Ver registro" class="btn-link btn-grid-action-ver" value="' . $data->id . '"><i class="fas fa-eye"></i></button> '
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

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?><?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#user-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?><?=    $this->registerJs(
        '$("document").ready(function(){
            $("#user-search").on("pjax:end", function() {
                $.pjax.reload({container:"#user-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#user_content_wrapper\').html();
                }
            });
    });'
    );
 ?>