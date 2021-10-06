<?php
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\helpers\Url;
use yii\widgets\Pjax;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\search\BannerSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Banners';
$this->params['breadcrumbs'][] = $this->title;
?>

<div style="display: none">
    <?=  yii\jui\DatePicker::widget(['name' => 'attributeName']); ?>
</div>


<div class="banner-index">
        <?php Pjax::begin(); ?>
    <div id="banner_content_wrapper" style="display:none">
		<?php yii\widgets\Pjax::begin(['id' => 'banner-search']) ?>
		<?php echo $this->render('_search', ['model' => $searchModel]); ?>
		<?php yii\widgets\Pjax::end();  ?>
	</div>


    <div class="row">
        <div class="col-md-4">
        	<h1><?= Html::encode($this->title) ?></h1>
        </div>
        <div class="col-md-8 text-right"><br/>
        	<button class="btn btn-success btncreate" data-href="<?= Url::to(['banner/create']); ?>" title="Nuevo banner"><i class="fa fa-file"></i> Nuevo banner</button>
        </div>        
    </div>

    <span data-url="<?= Url::to(['banner/reportexcelid']); ?>" id="reportid"></span>
    <div class="windowForm" 
         data-window="500,500" 
         data-ref="banner" 
         data-url="<?= Url::to(['banner/create']); ?>" 
         data-update="<?= Url::to(['banner/update']); ?>" 
         ></div>

    <div class="windowpdf" 
         title="PDF" 
         data-url="<?= Url::to(['banner/reportpdf']); ?>" 
         style="display: none"></div>

    <div class="windowpdfid" 
         title="PDF VIEW" 
         data-url="<?= Url::to(['banner/viewpdf']); ?>" 
         style="display: none"></div>

    <div class="windowdelete1" 
         title="Alerta!!!"
         data-url="<?= Url::to(['banner/suprimir']); ?>" 
         style="display: none">
         <?php yii\widgets\ActiveForm::begin(['id'=>'formDeleteItem', 'action'=>['delete']]); yii\widgets\ActiveForm::end() ?>
         <h4 class="text-center text-danger">Esta seguro de eliminar este registro?</h4></div>

    <div class="windowdeletebloque" 
         title="Alerta!!!"
         data-url="<?= Url::to(['banner/suprimirbloque']); ?>" 
         style="display: none"><h4 class="text-center text-danger">Esta seguro de eliminar?</h4></div> 

    <div class="windowvista" 
         data-window="0,0" 
         title="Vista"
         data-url="<?= Url::to(['banner/view']); ?>" 
         style="display: none"></div>

    <div class="windowordenar" 
         title="Ordenar"
         data-window="0,0" 
         data-url="<?= Url::to(['banner/orden']);  ?>" 
         data-render="<?= Url::to(['banner/renderorden']); ?>" 
         style="display: none"></div>
         
    	<?php  yii\widgets\Pjax::begin(['id' => 'banner-grid'])  ?> 
		<?= ListView::widget([
	        'dataProvider' => $dataProvider,
	        //'itemOptions' => ['class' => 'item'],
			'options'=>['class'=>'list-view row'],
	        /*'itemView' => function ($model, $key, $index, $widget) {
	        	return Html::a(Html::encode($model->id), ['view', 'id' => $model->id]);
	        },*/
			'itemView'=>'_itemView',
			'itemOptions' => ['class' => 'item col-sm-6 col-md-4'],
        ]) ?>
            <?php Pjax::end(); ?>
</div>

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){ if(localStorage.getItem("x") != null){$.pjax.reload("#banner-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?= $this->registerJs(
        '$("#banner-search").on("pjax:end", function() {
                $.pjax.reload({container:"#banner-grid"});
            });
            $(\'[data-toggle="popover"]\').popover();
            $(\'[rel=popover]\').popover({
                html: true,
                content: function () {
                    return $(\'#banner_content_wrapper\').html();
                }
            });
		$(".btncreate").click(function(){
			var win = $(".windowForm");
			win.load($(this).data("href"));
			win.dialog({
				modal:true,
				width: 600,
				height: 450,
				buttons: [
					{
						text: "Guardar",
						click: function() {
							$("#banner-form").submit();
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
							$("#banner-form").submit();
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


$( document ).on("submit", "#banner-form", function(e){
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
				$.pjax.reload({container: "#banner-grid"});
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
				$.pjax.reload({container: "#banner-grid"});
				myWindow.dialog("close");
			}
			else{				
				myWindow.html(resp);
			}
		},
	});
});
	'
    );
 ?>