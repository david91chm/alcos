<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\web\View;
/* @var $model app\models\Bloque */
/* @var $form yii\widgets\ActiveForm */
$listWidgets=Yii::$app->params["listWidgets"];
//$typeContent=array_keys($listWidgets);
$cont='';
foreach($widgetId["attributes"] as $k=>$li){
	$cont.='<label for="'.$k.'">'.$li.'</label>: ';
	$cont.='<input type="text" name="'.$k.'" id="'.$k.'" size="50"/><hr/>';
}
/*foreach($attributes as $key=>$val){
	print $val;
}*/
$this->registerJs('
	$(document).on("submit", "#upload_form", function(e){
		e.preventDefault();
		var elm=$(this);
		var action=$(this).attr("action");
		$.ajax({
			url:action,
			type:"POST",
			contentType:false,
			//data:data,
			data: new FormData( this ),
			processData:false,
			cache:false,
			success : function(d) {				
				$("#dmc_dialog").html(d);
			},
		});
	});
	$(document).on("click", ".galeria_imgs >.dir_src>img", function(){
		/*$("#bloque-fondo_bloque").val($(this).attr("id"));*/
		//alert($(this).data("src"));
		$( "#dmc_dialog" ).dialog( "close" );
		$("#id_img").val($(this).data("src"));
		$("#descripcion").val($(this).attr("alt"));
		$("#dmc_dialog_widget").dialog({
			width:800,
			height:450,
			title:"Detalles",
			modal:true,
			buttons: [{
				text: "Aceptar",
				icon: "ui-icon-heart",
				click: function(){
					var html="<div class=\"item_slide col-md-12\" data-id_img=\""+$("#id_img").val()+"\" data-descripcion=\""+$("#descripcion").val()+"\">";
					html+="<div style=\"background-image:url("+$("#id_img").val()+"); width:120px; height:70px; background-position:center; background-size:cover; background-repeat:no-repeat; float:left; margin-right:20px;\"></div> <h4>"+$("#descripcion").val()+"</h4><i class=\"fa fa-close\" style=\"float:right;  margin-top:-40px;\"></i></div>";
					$("#list_content").append(html);
					$( this ).dialog( "close" );
				}
			}]
		});
	});
	$(document).on("click", "#list_content > .item_slide > .fa-close", function(e){
		e.preventDefault();
		//alert($(this).attr("id"));
		if(confirm("¿Estás serguro de eliminar?")){
			$(this).parent().remove();
		}
	});
	$("#open_upload_image").click(function(){
		$("#dmc_dialog").load("'.Url::to(['uploads/loadgaleria']).'", {categoria:"'.$model->tableName().'"});
		$("#dmc_dialog").dialog({
			width:1000,
			height:450,
			title:"Galeria",
			modal:true
		});
	});
	/*$("#bloque-type_cnt").change(function(){
		if(typeContent[$(this).val()])
			$("#dmc_dialog_widget").html(typeContent[$(this).val()]);
		else
			$("#dmc_dialog_widget").html("");
	});*/
	$(document).on("submit", "#Bloque_form", function(e){
		var bloques={};
		$("#list_content > .item_slide").each(function(ind, elm){
			var data={id_img:$(this).data("id_img"), descripcion:$(this).data("descripcion")};
			bloques[ind]=data;
		});
		var myJSON = JSON.stringify(bloques);
		$("#bloque-content_bq").val(myJSON);
		//alert(myJSON);
	});
    ', View::POS_READY,
    'my-button-handler'
);
$datos=json_decode($model->content_bq, true);
$listDatos=count($datos)>0?$datos:[];
?>

<div class="bloque-form row">
    <?php $form = ActiveForm::begin(["id"=>"Bloque_form"]); ?>
	<div class="col-md-4">
		<?= $form->field($model, 'titulo_bloque')->textInput(['maxlength' => true]) ?>
		<?= $form->field($model, 'type_cnt')->hiddenInput()->label(false) ?>
	</div>

	<div class="col-md-8">
		<?= $form->field($model, 'content_bq', ['template'=>'<i id="open_upload_image" class="fa fa-picture-o"></i> {label}{input}{error}'])->hiddenInput() ?>
		<div id="list_content" class="row">
		<?php foreach($listDatos as $key=>$li){ ?>
			<div class="item_slide col-md-12" data-id_img="<?= $li["id_img"] ?>" data-descripcion="<?= $li["descripcion"] ?>">
				<div style="background-image:url(<?= $li["id_img"] ?>); width:120px; height:70px; background-position:center; background-size:cover; background-repeat:no-repeat; float:left; margin-right:20px;"></div>
				<h4><?= $li["descripcion"] ?></h4><i class="fa fa-close" style="float:right;  margin-top:-40px;"></i>
			</div><br/>&nbsp;
		<?php } ?>
		</div>
	</div>

    <div class="form-group col-md-12">
        <?= Html::submitButton($model->isNewRecord ? Yii::t('app', 'Create') : Yii::t('app', 'Modificar'), ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
<div id="dmc_dialog"></div>
<div id="dmc_dialog_widget" style="display:none;"><?= $cont ?></div>