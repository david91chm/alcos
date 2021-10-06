<?php
use yii\helpers\Html;
use yii\jui;
use yii\helpers\Url;
use yii\widgets\Pjax;
use yii\grid\GridView;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\FilesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Archivos';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="files-index">
        <?php Pjax::begin(); ?>
    <div id="files_content_wrapper" style="display:none">
                    <?php   yii\widgets\Pjax::begin(['id' => 'files-search']) ?>                <?php  echo $this->render('_search', ['model' => $searchModel]); ?>
            <?php   yii\widgets\Pjax::end();  ?>            </div>


    <div class="row">
			<div class="col-md-5">
				<h1><?= Html::encode($this->title) ?></h1>
			</div>
			<div class="col-md-7 text-right"><br/>
				<?= Html::a('<i class="fas fa-file"></i> Subir Archivo', ['create'], ['class'=>'btn btn-success btn_create', "title"=>"Nuevo promocion"]) ?>
			</div>
		</div>

    <span data-url="<?= Url::to(['files/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowForm" id="myModalForm"
         data-window="500,500" 
         data-ref="files" 
         data-url="<?= Url::to(['files/create']); ?>" 
         data-update="<?= Url::to(['files/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['files/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['files/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete" 
         title="Alerta!!!"
         data-url="<?= Url::to(['files/suprimir']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['files/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['files/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['files/orden']);  ?>" 
         data-render="<?= Url::to(['files/renderorden']); ?>" 
         style="display: none"></div>
         
    <?php  yii\widgets\Pjax::begin(['id' => 'files-grid'])  ?> 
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
            	'attribute'=>'category',
            	'value'=>function($model) {
            		return $model->getCategories($model->category);
            	}
            ],
            [
            	'attribute'=>'fileLabel',
            	'value'=>function($model){
            		return Html::a($model->fileLabel, $model->fileUrl, ['target'=>'_blank']);
            	},
            	'format'=>'raw'
            ],
            [
            	'attribute'=>'publicar',
            	'value'=>function($model){
            		return $model->publicar?'<i class="fa fa-check"></i>':'';
            	},
            	'format'=>'raw'
            ],
            //'fileUrl:url',
            //'typeFile',
            //'orden',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        return ''
        . '<button title="Eliminar registro" class="btn-link btn-grid-action-delete" value="' . $data->id . '" ><i class="fas fa-trash-alt text-warning"></i></button> '
        . Html::button('<i class="fa fa-edit"></i>', ['class'=>'link_update btn-link', 'value'=>Url::to(['update', 'id'=>$data->id])])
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
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#files-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?= $this->registerJs('
$(".btn_create").click(function(evt){
			evt.preventDefault();
			var win = $(".windowForm");
			win.load($(this).attr("href"));
			win.dialog({
				modal:true,
				width: 600,
				height: 450,
				buttons: [
					{
						text: "Guardar",
						click: function() {
							$("#files-form").submit();
			      		},
						"class":"btn btn-primary"
			    	},
					{
						text: "Cancelar",
						click: function() {
							$( this ).dialog( "close" );
			      		},
						"class":"btn btn-danger"
			    	}
			  ]
			});
		});
$(document).on("click", ".link_update", function(evt){
	evt.preventDefault();
	var myWindow = $(".windowForm");
	myWindow.load($(this).val());
			myWindow.dialog({
				title:"Modificar",
				modal:true,
				width: 600,
				height: 450,
				buttons: [
					{
						text: "Guardar",
						click: function() {
							$("#files-form").submit();
			      		},
						"class":"btn btn-primary"
			    	},
					{
						text: "Cancelar",
						click: function() {
							$( this ).dialog( "close" );
			      		},
						"class":"btn btn-danger"
			    	}
			  ]
			});
});


$( document ).on("submit", "#files-form", function(e){
	e.preventDefault();
	var elm=$(this);
	var myWindow = $(".windowForm");
	var action=elm.attr("action");
	$.ajax({
		url:action,
		type:"POST",
		contentType:false,
		//data:data,
		data: new FormData( this ),
		processData:false,
		//datatype: "json",
		cache:false,
		success : function(resp) {
			var id = Number(resp);
			if(!isNaN(id)){				
				elm[0].reset();
				$.pjax.reload({container: "#files-grid"});
				myWindow.dialog("close");
			}
			else{				
				myWindow.html(resp);
			}
		},
	});
});


$(document).on("click", ".link_delete", function(evt){
	evt.preventDefault();
	var myWindow = $(".windowdelete1");
	myWindow.find("#formDeleteItem").attr("action", $(this).val());
	myWindow.load($(this).val());
			myWindow.dialog({
				title:"Eliminar",
				modal:true,
				width: 350,
				height: 250,
				buttons: [
					{
						text: "Eliminar",
						click: function() {
							$("#formDeleteItem").submit();
			      		},
						"class":"btn btn-danger"
			    	},
					{
						text: "Cancelar",
						click: function() {
							$( this ).dialog( "close" );
			      		},
						"class":"btn btn-default"
			    	}
			  ]
			});
});

$( document ).on("submit", "#formDeleteItem", function(e){
	e.preventDefault();
	var elm=$(this);
	var myWindow = $(".windowdelete1");
	var action=elm.attr("action");
	$.ajax({
		url:action,
		type:"POST",
		contentType:false,
		//data:data,
		data: new FormData( this ),
		processData:false,
		//datatype: "json",
		cache:false,
		success : function(resp) {
			var id = Number(resp);
			if(!isNaN(id)){				
				elm[0].reset();
				$.pjax.reload({container: "#files-grid"});
				myWindow.dialog("close");
			}
			else{				
				myWindow.html(resp);
			}
		},
	});
});
');
?>