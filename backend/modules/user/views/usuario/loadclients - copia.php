<?php
use yii\helpers\Html;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $searchModel backend\modules\user\models\UsuarioSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/*
 * $this->registerJsFile(Yii::$app->request->BaseUrl."/js/jquery-ui.js",['depends' => [\yii\web\JqueryAsset::className()]]);
 * $this->registerCssFile(Yii::$app->request->BaseUrl."/css/jquery-ui.css");
 */
/*
 * $this->registerJs('
 * var delete_group={};
 *
 * ', yii\web\View::POS_READY,
 * 'my-button-handler'
 * );
 */
?>
<div style="display: none">
    <?=yii\jui\DatePicker::widget ();?>
</div>
<?php

$this->registerJs ( '
	$( document ).on("submit", "#from_activate", function(e){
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
			success : function(resp) {
				//alert(resp.length);
				if(resp.length<50){
                    window.open(resp, "_blank");
                    $.pjax.reload({container: "#grid_view1"});
					$("#window_activate").dialog("close");
				}
				else{
					$("#window_activate").html(resp);
				}
			},
		});
	});
    var idComb=null;
    $("#datos tr td").click(function(){
        idComb=$(this).parent().attr("id");
        console.log(idComb);
        $(this).parent().attr("class", "selected");
        $(this).parent().siblings().removeAttr("class");
    });
    $("#datos1 tr td").click(function(){
        /*idComb=$(this).parent().attr("id");
        console.log(idComb);*/
        var elm=$(this).parent();
        var idu=elm.attr("id");
        elm.attr("class", "selected");
        elm.siblings().removeAttr("class");
        if(idComb){
            //$("#codigo2").text(elm.data("codigo"));
            //$("#codigo1").text(idComb);
            $("#window_combine").html(\'<p class="alert alert-primary"><i class="fa fa-question-circle"></i> Está seguro de sustituir al codigo <b>\'+elm.data("codigo")+\'</b> por <b>\'+idComb+\'</b>?</p>\');
            $("#window_combine").dialog({
                title:"Combinar código",
                width:500,
                height:350,
                modal:true,
                buttons:[
                    {
                        text: "Aceptar",
                        id: "button-ok",
                        icon: "ui-icon-heart",
                        click: function() {
                            $("#button-ok").attr("disabled", true);
                            $("#button-cancel").attr("disabled", true);
                            $(this).attr( "disabled", "disabled" );
                            $.post("' . Url::to ( [ 
		"combinarcodigo"
] ) . '", {codWeb:idu, codSai:idComb}, function(resp){
                                if(resp==1){
                                    idComb=null;
                                    elm.remove();
                                    $("#button-cancel").attr("disabled", false);
                                    $("#datos tr.selected").remove();
                                    $("#window_combine").html("<br/><p class=\'alert alert-success\'>Código de Cliente se ha combinado correctamente</p>");
                                    setTimeout(function(){
                                        $("#window_combine").dialog("close");
                                    }, 2000);
                                }
                            });
                        }
                    },
                    {
                        text: "Cancelar",
                        id:"button-cancel",
                        icon: "ui-icon-heart",
                        click: function() {
                            idComb=null;
                            $("#datos tr, #datos1 tr").removeAttr("class");
                            $("#window_combine").dialog("close");
                        }
                    }
                ]
            });
        }
    });
    $("#btn_insertCli").click(function(){
        $(this).append("<img src=\"' . Yii::$app->request->BaseUrl . '/media/loading.gif\">");
        $("#btn_insertCli").attr("disabled", "disabled");
        $.post("' . Url::to ( [ 
		"insertnewclients"
] ) . '", function(resp){
            $("#btn_insertCli img").remove();
            if(!isNaN(resp)){
                location.replace("' . Url::to ( [ 
		"index"
] ) . '");
            }
            else{
                alert("Ocurrió algún error");
            }
        });
    });
    ' );
$style = '
.alert{position:relative;padding:.75rem 1.25rem;margin-bottom:1rem;border:1px solid transparent;border-radius:.25rem}
.alert-primary{color:#004085;background-color:#cce5ff;border-color:#b8daff}
.alert-success{color:#155724;background-color:#d4edda;border-color:#c3e6cb}
#datos tr.selected td, #datos1 tr.selected td{
    background-color:#F9E6BD;
}
 ';
// print_r($listNoWeb); exit();
$this->registerCss ( $style );
$this->title = 'Lista de Clientes no registrados';
$this->params ['breadcrumbs'] [] = $this->title;
?>
<div class="row">
	<div class="col-md-7">
		<h1><?=Html::encode ( $this->title )?></h1>
	</div>
	<div class="col-md-5" style="text-align: right;">
		<br />
		<button type="button" id="btn_insertCli" class="btn btn-success">Insertar
			Clientes</button>
        <?=Html::a ( 'Atr&aacute;s', [ 'index'], [ 'class' => 'btn btn-success'] )?>
	</div>
</div>
<div class="row">
	<div class="col-md-6">
		<h3>Clientes nuevos del SAI</h3>
		<input id="searchTerm" type="text"
			onkeyup="doSearch('datos', 'searchTerm')" class="form-control"
			style="width: 250px;" /> <br />
		<table class="table table-condensed" style="width: 100%" id="datos">
			<tr>
				<th>No.</th>
				<th>C&oacute;digo</th>
				<th>Nombre</th>
				<th>Tel&eacute;fono</th>
				<th>Direcci&oacute;n</th>
				<!--<th>Uni. Negocio</th>-->
			</tr>
            <?php
												/*
												 * print '<pre>';
												 * print_r($listIdUsr);
												 * print '</pre>';
												 */
												$nro = 0;
												foreach ( $listNoWeb as $key => $model ) {
													?>
            <tr id="<?=$model ['codigo_cliente']?>">
				<td><?=($key + 1)?></td>
				<td><?=$model ['codigo_cliente']?></td>
				<td><?=$model ['nombre']?></td>
				<td><i class="fa fa-phone" title="<?=$model ['telefono']?>"></i></td>
				<td><i class="fa fa-map-marker" title="<?=$model ['direccion']?>"></i></td>
				<!--<td><?=$model ['unidad_negocio']?></td>-->
			</tr>
            <?php
												}
												?>
        </table>
	</div>
	<div class="col-md-6">
		<h3>Clientes no Existentes en el SAI</h3>
		<input id="searchTerm1" type="text"
			onkeyup="doSearch('datos1', 'searchTerm1')" class="form-control"
			style="width: 250px;" /> <br />
		<table class="table table-condensed" style="width: 100%" id="datos1">
			<tr>
				<th>N°</th>
				<th>Código</th>
				<th>Nombre</th>
				<th>Teléfono</th>
				<th>Dirección</th>
				<!--<th>Uni. Negocio</th>-->
			</tr>
            <?php
												foreach ( $listNoSai as $j => $user ) {
													if ($user ['otros'] == 1) {
														?>
            <tr id="<?=$user ["otros"]?>"
				data-codigo="<?=$user ["otros"]?>">
				<td><?=($j + 1)?></td>
				<td><?=$user ["otros"]?></td>
				<td><?=$user ["first_name"]?></td>
				<td><i class="fa fa-phone" title="<?=$user ["phone"]?>"></i></td>
				<td><i class="fa fa-map-marker" title="<?=$user ["address"]?>"></i></td>
				<!--<td><?=$user ["idu"]?></td>-->
			</tr>
            <?php
													}
												}
												?>
        </table>
        <?php
								$time_out = $ctl->microtime_float ();
								echo "Tiempo empleado: " . ($time_out - $time_in);

								?>
	</div>
</div>
<script language="javascript">
		function doSearch(tableId, keySearch){
			var tableReg = document.getElementById(tableId);
			var searchText = document.getElementById(keySearch).value.toLowerCase();
			var cellsOfRow="";
			var found=false;
			var compareWith="";
			// Recorremos todas las filas con contenido de la tabla
			for (var i = 1; i < tableReg.rows.length; i++){
				cellsOfRow = tableReg.rows[i].getElementsByTagName('td');
				found = false;
				// Recorremos todas las celdas
				for (var j = 0; j < cellsOfRow.length && !found; j++){
					compareWith = cellsOfRow[j].innerHTML.toLowerCase();
					// Buscamos el texto en el contenido de la celda
					if (searchText.length == 0 || (compareWith.indexOf(searchText) > -1)){
						found = true;
					}
				}
				if(found){
					tableReg.rows[i].style.display = '';
				} else {
					// si no ha encontrado ninguna coincidencia, esconde la
					// fila de la tabla
					tableReg.rows[i].style.display = 'none';
				}
			}
		}
	</script>
<div id="window_combine" style="display: none;">
	<br />

</div>
<div id="window_modal"
	style="position: fixed; left: 0; top: 0; background-color: rgba(0, 0, 0, .5); width: 100%; height: 100%; z-index: 2000; display: none;">
	<br> <br> <br> <br>
	<div
		style="background-color: #fff; border-radius: 20px; border: 3px solid rgba(0, 0, 0, .8); width: 60%; height: auto; padding: 15px; margin: auto; float: none;">
		<br /> <br />
		<center>
			<h3>Importando datos...</h3>
		</center>
		<br /> <br />
	</div>
</div>