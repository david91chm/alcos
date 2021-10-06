<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\GridView;
use yii\widgets\ListView;
use yii\widgets\DetailView;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\Producto */

$this->title = "Detalles: ".$model->nombre;
\yii\web\JqueryAsset::register($this);
$this->params['breadcrumbs'][] = ['label' => 'Productos', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs("
	$( '#tabs' ).tabs();

	", yii\web\View::POS_READY,
    'my-button-handler'
);
yii\jui\DatePicker::widget(['name' => 'attributeName']);
$attributes=[
	'codigo',
	'nombre',
	'nombre_web',
	//'clase.nombre',
	[
		'attribute'=>'clase_id',
		'value'=>function($model){
			return $model->clase->nombre;
		}
	],
	[
		'attribute'=>'publicar',
		'value'=>function($model){
			return $model->publicar?'<span class="ui-icon ui-icon-check"></span> Publicado':'';
		},
		'format'=>'raw'
	],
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
			return $model->nuevo?'<span class="ui-icon ui-icon-check"></span>':'';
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
];


$attrib=[];
$typeUsers=\backend\modules\user\models\TypeUser::find()->where("idtp!=1")->all();
$listAtributos=\backend\models\Atributos::find()->where("id<3")->all();
$listAtrib=\backend\models\Atributos::find()->all();
//print_r($listAtributos);
foreach($listAtributos as $key=>$at){
	//print $model->id.", ".$at->id."";
	$attributesAdd=$model->getAtributesBusqueda($model->id, $at->id);
	if(count($attributesAdd)>0){
		$add="";
		//print
		//print count($attributesAdd)." -> ".$at->titulo."<br/>";
		/*foreach($attributesAdd as $k=>$atr){
			$lines = json_decode($atr["descripcion"]);
			if(!is_array($lines))
				break;
			$line="";
			foreach($lines as $k=>$l){
				$line.='<p>'.$l.'</p>';
			}
			$add.=$line;
			$line="";
		}*/
		$lines=[];
		foreach($attributesAdd as $k=>$atr){
			//$add.=$atr["descripcion"]."<br/>";
			$lines = json_decode($atr["descripcion"]);
			$lines=is_array($lines)?$lines:[];
		}
		$textAttr="";
		foreach($lines as $key=>$a){
			$textAttr .= '<p>'.$a."</p>";
		}
		array_push($attributes, [
			'label'=>$at->titulo,
			'value'=>$textAttr,
			'format'=>'raw',
		]);
		$add="";
	}
}


/*foreach($listAtrib as $key=>$at){
	//print $model->id.", ".$at->id."";
	$attributesAdd=$model->getAtributesExtras($model->id, $at->id);
	if(count($attributesAdd)>0){
		$add="";

		$lines=[];
		$textAttr='';
		foreach($attributesAdd as $k=>$atr){
			//$add.=$atr["descripcion"]."<br/>";
			$lines = json_decode($atr["descripcion"]);
			$textAttr=$atr["descripcion"];
		}
		array_push($attrib, [
			'label'=>$at->titulo,
			'value'=>$textAttr,
			'format'=>'raw',
		]);
		$add="";
	}
}*/
$attributesAdd=$model->getAtributesExtras1($model->id);
//print_r($attributesAdd);
	if(count($attributesAdd)>0){
		$add="";

		$lines=[];
		$textAttr='';
		foreach($attributesAdd as $k=>$atr){
			//$add.=$atr["descripcion"]."<br/>";
			$lines = json_decode($atr["descripcion"]);
			$textAttr=$atr["descripcion"];
			
			array_push($attrib, [
    			'label'=>$atr["titulo"],
    			'value'=>$atr["descripcion"],
    			'format'=>'raw',
    		]);
		}
		
		$add="";
	}
?>
<div style="display: none">
</div>



<div id="tabs">
	<a href="<?= Url::to(['index'])?>" class="ui-button ui-corner-all ui-widget ui-button-icon-only ui-dialog-titlebar-close" title="Close" style="float:right;padding: .0em .7em; margin-top:7px; margin-right:7px;"><span class="ui-button-icon ui-icon ui-icon-closethick"></span><span class="ui-button-icon-space"></span>Close</a>
  <ul>
    <li><a href="#tabs-1">Detalle Producto: <?= $model->codigo ?></a></li>
    <li><a href="#tabs-2">Precio por Usuario</a></li>
    <li><a href="#tabs-3">Galería</a></li>
    <li><a href="#tabs-4">Síntomas</a></li>
      <!--<li><a href="#tabs-5">Comentarios</a></li>-->
	<li><a href="#tabs-6">Descripción</a></li>
  </ul>
  <div id="tabs-1">
    <div class="producto-view row">
		<!--<h1><?= Html::encode($this->title) ?></h1>-->
		<div class="col-md-7">
			<?= DetailView::widget([
			'model' => $model,
			'attributes' => $attributes,
			]) ?>
			<?= Html::Button('<i class="fa fa-plus-circle"> Añadir más atributos</i>', ['class' => 'btn btn-success', 'title'=>'Añadir más atributos', 'id'=>'btn_addattibutes']) ?>
		</div>
		<div class="col-md-5">
			<h5>Usuarios que pueden ver y hacer pedidos de este producto</h5>
			<?php $form = ActiveForm::begin(['id' => 'typeuser-form']); ?>
			<ul style="list-style:none;">
				<?php foreach($typeUsers as $key=>$v){
				$checked=in_array($v->idtp, $listMuestras)?"checked":"";
				?>
				<li><label><input type="checkbox" name="muestras[]" value="<?= $v->idtp ?>" <?= $checked ?>/> <?= $v->name_tipo_user ?></label></li>
				<?php } ?>
			</ul>

			<div class="form-group" style='display:none'>
			<?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
			</div>

			<?php ActiveForm::end(); ?>
		</div>
	</div>
  </div>
  <div id="tabs-2">
    <button title="Editar registro" class="btn-link" id="btn_addpreciouser" value="<?= $model->id; ?>" >
			<i class="fas fa-file text-info"> Editar registro</i>
		</button>
    <?php  yii\widgets\Pjax::begin(['id' => 'productoprecio-grid'])  ?>
            <?= GridView::widget([
		'id' => 'gridp2',
    'dataProvider' => $listPrecios,
        //'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
        [
					'class' => 'yii\grid\CheckboxColumn',
					'checkboxOptions' => ['class' => 'xkmlosuk']
        ],
			//'id',
				[
						'attribute'=>'precio',
						'value'=>function($data){
						return ($data->tipo_moneda==1?'Bs. ':'$us').' '.$data->precio;
						}
				],
				[
					'attribute'=>'type_user_idtp',
					'value'=>function($model){
						return $model->typeuser->name_tipo_user.": ".$model->typeuser->description;
					}
				],
            //'subclase_id',
            //'orden',
            //'muestra',
        [
        'attribute' => 'Acciones',
        'format' => 'raw',
        'value' => function($data) {
        if($data->type_user_idtp!=1){
            return '<button title="Editar registro" class="btn_precio_edit" value="' . $data->id . '" ><i class="fas fa-edit text-info"></i></button> '.
                '<button title="Eliminar registro" class="btn_precio_delete" data-href="' . Url::to(["/productoprecio/delete", "id"=>$data->id]) . '" ><i class="fas fa-trash text-info"></i></button> ';
        }
        return '';
        }
        ]

        //['class' => 'yii\grid\ActionColumn'],
        ],
        ]); ?>
		<?php yii\widgets\Pjax::end() ?>
  </div>
  <div id="tabs-3">
	  <div style="font-size:2.5em;cursor: pointer">
			<button title="Editar registro" class="btn-link btn-grid-action-edit" value="<?= $model->id; ?>" >
				<i class="fas fa-file text-info"></i>
			</button>
		</div>
		<div class="windowcreate"
			 data-window="500,400"
			 data-ref="archivos"
			 data-url="<?= Url::to(['producto/addgaleria']); ?>"
			 data-update="<?= Url::to(['producto/addgaleria']); ?>"
			 ></div>
		<!--<div class="windowcreate"
			 data-window="700,500"
			 data-ref="pertenece"
			 data-url="<?= Url::to(['producto/addsintomas', 'id'=>$model->id]); ?>"
			 data-update="<?= Url::to(['producto/addsintomas', 'id'=>$model->id]); ?>"
			 ></div>-->

		<div id="win_addsintomas"
			 data-window="0,0"
			 title="Vista"
			 data-url="<?= Url::to(['producto/addsintomas']); ?>"
			 style="display: none"></div>

		<?php  yii\widgets\Pjax::begin(['id' => 'galeria-grid'])  ?>
		<?= ListView::widget([
			'id' => 'grid1',
            'dataProvider' => $dataProvider,
			'layout' => "{summary}\n{items}\n<div class=\"col-md-12\" style=\"clear:both;\">{pager}</div>",
            'itemView'     => '_itemView',
            'id'           => false,
            'options'      => [
                'tag' => 'div',
				'class'=> 'row',
            ],
            'itemOptions'  => [
                'tag' => false,
            ],
        ]); ?>
		<?php yii\widgets\Pjax::end() ?>
  </div>
  <div id="tabs-4">
		<button title="Editar registro" class="btn-link" id="btn_addsintomas" value="<?= $model->id; ?>" >
			<i class="fas fa-file text-info"></i> 
		</button>
    <?php  yii\widgets\Pjax::begin(['id' => 'sintomas-grid'])  ?>
            <?= GridView::widget([
		'id' => 'grid2',
        'dataProvider' => $listSintomas,
        //'filterModel' => $searchModel,
        'columns' => [
        //['class' => 'yii\grid\SerialColumn'],
        [
        'class' => 'yii\grid\CheckboxColumn',
        'checkboxOptions' => ['class' => 'xkmlosuk']
        ],
			//'id',
            'sintomas.nombre_sintoma',
            //'nombre',
            //'subclase_id',
            //'orden',
            //'muestra',
       	[
       		'label'=>'',
       		'value'=>function($model){
       		return Html::button('<i class="fas fa-trash"></i>', ['data-href'=>Url::to(['eliminarsintoma']), 'class'=>'eliminar_sintoma', 'data-producto_id'=>$model->producto_id, 'data-sintomas_id'=>$model->sintomas_id]);
       		},
       		'format'=>'raw'
       	],
        /*[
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
        ]*/

        //['class' => 'yii\grid\ActionColumn'],
        ],
        ]); ?>
		<?php yii\widgets\Pjax::end() ?>
  </div>
    <!--<div id="tabs-5">
    <p>Duis cursus. Maecenas ligula eros, blandit nec, pharetra at, semper at, magna. Nullam ac lacus. Nulla facilisi. Praesent viverra justo vitae neque. Praesent blandit adipiscing velit. Suspendisse potenti. Donec mattis, pede vel pharetra blandit, magna ligula faucibus eros, id euismod lacus dolor eget odio. Nam scelerisque. Donec non libero sed nulla mattis commodo. Ut sagittis. Donec nisi lectus, feugiat porttitor, tempor ac, tempor vitae, pede. Aenean vehicula velit eu tellus interdum rutrum. Maecenas commodo. Pellentesque nec elit. Fusce in lacus. Vivamus a libero vitae lectus hendrerit hendrerit.</p>
  </div>-->
	<div id="tabs-6">
    <div class="producto-view row">
		<!--<h1><?= Html::encode($this->title) ?></h1>-->
		<div class="col-md-8">
		   
			<?php /*DetailView::widget([
			'model' => $model,
			'attributes' => $attrib,
			])*/ ?>
		<div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
		    <?php foreach($attributesAdd as $k=>$atr){ ?>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="headingOne">
      <h4 class="panel-title">
        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapse<?= $atr["id"] ?>" aria-expanded="true" aria-controls="collapse<?= $atr["id"] ?>">
          <?= $atr["titulo"] ?>
        </a>
        <i class="fa fa-edit btn_editattib" style="float: right;" data-href="<?= Url::to(['producto/add-attrib', 'id'=>$model->id, 'idat'=>$atr["id"]]) ?>"></i>
      </h4>
    </div>
    <div id="collapse<?= $atr["id"] ?>" class="panel-collapse collapse <?= $k==0?'in':'' ?>" role="tabpanel" aria-labelledby="headingOne">
      <div class="panel-body">
        <?= $atr["descripcion"] ?>
      </div>
    </div>
  </div>
  <?php } ?>
</div>
		</div>

	</div>
  </div>
</div>

<?= $this->registerJsFile(Yii::getAlias('@web') . '/type/dist/bundle.js', ['depends' => [\yii\web\JqueryAsset::className()]]); ?>
<?= $this->registerJs('$(".btn-excel").click(function(){window.location.assign($(this).data("url"));}); setInterval(function(){
			if(localStorage.getItem("x") != null){$.pjax.reload("#galeria-grid", {timeout: false}); localStorage.removeItem("x")  } },1000);  ', \yii\web\View::POS_READY); ?>
<?= $this->registerJs(
	'
		$(document).on("click", ".deleteIng", function(){
			var id=$(this).attr("id");
			if(confirm("¿Estás seguro de eliminar?")){
				$.post("'.Url::to(["/archivos/eliminarimg"]).'", {id:id}, function(d){
					$.pjax.reload({container:"#galeria-grid"});
				});
			}
		});
		$(document).on("click", ".btn_banner_prin", function(){
			var id=$(this).attr("id");
			var data = {};
			data[id]=0;
			$.each($(this).parent().parent().siblings(".col-md-3"), function(ind, elm){
				//alert($(elm).attr(\'id\'));
				data[$(elm).attr(\'id\')]=ind+1;
			});
			console.log(data);
			if(confirm("¿Asignar como imagen de catálogo?")){
				$.post("'.Url::to(["/archivos/imagencatalogo"]).'", {id:id, data:data}, function(d){
					$.pjax.reload({container:"#galeria-grid"});
				});
			}
		});
		//$.pjax.reload({container:"#galeria-grid"});
		$("#producto-search").on("pjax:end", function() {
				$.pjax.reload({container:"#producto-grid"});
		});
		$("#btn_addsintomas").click(function(){
			$("#win_addsintomas").load("'.Url::to(['producto/addsintomas', 'id'=>$model->id]).'");
			$("#win_addsintomas").dialog({
				width:700,
				height:500,
				title:"Agregar Síntoma",
				buttons:[
					{
						text: "Guardar",
						icon: "ui-icon-heart",
						click: function() {
							$("#pertenece-form").submit();

						}
					},
					{
						text: "Cancelar", //https://www.youtube.com/watch?v=Pig1g0HykeM
						icon: "ui-icon-heart",
						click: function() {
							$( this ).dialog( "close" );
						}
					}
				]
			});
			$( document ).on("submit", "#pertenece-form", function(e){
				//return false;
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
						//alert(d);
						if(d==1){
							$.pjax.reload({container: "#sintomas-grid"});
							//$.pjax({container: "#grid2"});
							$("#win_addsintomas").dialog("close");
						}
						else{
							$("#win_addsintomas").html(d);
						}
					},
				});
			});
		});
		$("#btn_addpreciouser").click(function(){
			$("#win_addsintomas").load("'.Url::to(['producto/addpreciouser', 'id'=>$model->id]).'");
			$("#win_addsintomas").dialog({
				width:700,
				height:500,
				title:"Agregar Precio",
				buttons:[
					{
						text: "Guardar",
						icon: "ui-icon-heart",
						click: function() {
							$("#productoprecio-form").submit();

						}
					},
					{
						text: "Cancelar", //https://www.youtube.com/watch?v=Pig1g0HykeM
						icon: "ui-icon-heart",
						click: function() {
							$( this ).dialog( "close" );
						}
					}
				]
			});
			$( document ).on("submit", "#productoprecio-form", function(e){
				//return false;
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
						//alert(d);
						if(d==1){
                            $.pjax.reload({container: "#productoprecio-grid"});
                            //$.pjax.reload({container:"#grid_ajax_producto"});
							//$.pjax({container: "#grid2"});
							$("#win_addsintomas").dialog("close");
						}
						else{
							$("#win_addsintomas").html(d);
						}
					},
				});
			});
		});
		$(document).on("click", ".btn_precio_delete", function(){
            if(confirm("Esta seguro de eliminar este elemento?")){
                $.post($(this).data("href"), {"'. Yii::$app->request->csrfParam.'":"'.Yii::$app->request->csrfToken.'"}, function(resp){
                    if(resp){
                        $.pjax.reload({container: "#productoprecio-grid"});
                    }
                });
            }
        });
		
        $(document).on("click", ".btn_precio_edit", function(){
			$("#win_addsintomas").load("'.Url::to(['producto/editpreciouser']).'", {id:$(this).val()});
			$("#win_addsintomas").dialog({
				width:700,
				height:500,
				title:"Editar Precio",
				buttons:[
					{
						text: "Guardar",
						icon: "ui-icon-heart",
						click: function() {
							$("#productoprecio-form").submit();

						}
					},
					{
						text: "Cancelar", //https://www.youtube.com/watch?v=Pig1g0HykeM
						icon: "ui-icon-heart",
						click: function() {
							$( this ).dialog( "close" );
						}
					}
				]
			});
			$( document ).on("submit", "#productoprecio-form", function(e){
				//return false;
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
						//alert(d);
						if(d==1){
							$.pjax.reload({container: "#productoprecio-grid"});
							//$.pjax({container: "#grid2"});
							$("#win_addsintomas").dialog("close");
						}
						else{
							$("#win_addsintomas").html(d);
						}
					},
				});
			});
		});
		
		
		$("#btn_addattibutes").click(function(){
			$("#win_addsintomas").load("'.Url::to(['producto/addattributes', 'id'=>$model->id]).'");
			$("#win_addsintomas").dialog({
				width:700,
				height:500,
				title:"Agregar Síntoma",
				buttons:[
					{
						text: "Guardar",
						icon: "ui-icon-heart",
						click: function() {
							$("#atributos_prod-form").submit();
						}
					},
					{
						text: "Cancelar", //https://www.youtube.com/watch?v=Pig1g0HykeM
						icon: "ui-icon-heart",
						click: function() {
							$( this ).dialog( "close" );
						}
					}
				]
			});
			$( document ).on("submit", "#atributos_prod-form", function(e){
				//return false;
				//alert();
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
						//alert(d);
						if(d==1){
							$.pjax.reload({container: "#grid2"});
							//$.pjax({container: "#grid2"});
							$("#win_addsintomas").dialog("close");
						}
						else{
							$("#win_addsintomas").html(d);
						}
					},
				});
			});
		});
		
		$(".btn_editattib").click(function(){
			$("#win_addsintomas").load($(this).data("href"));
			$("#win_addsintomas").dialog({
				width:700,
				height:500,
				title:"Editar Atributos",
				modal:true,
				buttons:[
					{
						text: "Guardar",
						icon: "ui-icon-heart",
						click: function() {
							$("#atrib_prod-form").submit();
						}
					},
					{
						text: "Cancelar", //https://www.youtube.com/watch?v=Pig1g0HykeM
						icon: "ui-icon-heart",
						click: function() {
							$( this ).dialog( "close" );
						}
					}
				]
			});
			$( document ).on("submit", "#atrib_prod-form", function(e){
				//return false;
				//alert();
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
						//alert(d);
						if(d==1){
							$.pjax.reload({container: "#grid2"});
							//$.pjax({container: "#grid2"});
							$("#win_addsintomas").dialog("close");
						}
						else{
							$("#win_addsintomas").html(d);
						}
					},
				});
			});
		});
		
		$( document ).on("click", ".add_attrs", function(e){
			$(this).parent().prev().append("<p><i class=\"fa fa-minus-circle delete_attr\"></i> <input name=\"attr["+$(this).attr("id")+"][]\" type=\"text\" size=\"35\" maxlength=\"50\"/></p>");
		});
		$( document ).on("click", ".delete_attr", function(e){
			$(this).parent().remove();
		});
		$( document ).on("click", ".eliminar_sintoma", function(e){
			var elm = $(this);
			$.post(elm.data("href"), {producto_id:elm.data("producto_id"), sintomas_id:elm.data("sintomas_id")}, function(d){
				if(d==1){
					$.pjax.reload({container: "#sintomas-grid"});
				}
				else{
					alert("Hubo un error al eliminar");
				}
			});
			//return false;
		});
    ');
 ?>
