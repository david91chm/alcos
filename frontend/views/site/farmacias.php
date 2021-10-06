<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @ var $model app\models\LoginForm */

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
$this->title = 'Lista de Farmacias ';
$this->params['breadcrumbs'][] = $this->title;
$this->registerJs('
	initMap();
	$.pjax.reload({container:"#list_farmacias-grid"});
	$(document).on("pjax:success", function() {
		var lat=$("#table_data").data("clat");
		var lng=$("#table_data").data("clng");
		centerMap(lat, lng);
		clearMarkers();
		$(".map_position").each(function(ind, elm){
			if($(elm).data("lat")!=0 && $(elm).data("lat")!="" && $(elm).data("lng")!=0 && $(elm).data("lng")!=""){
				//alert($(elm).data("lat")+" "+$(elm).data("lng"));
				addMarker($(elm).data("lat"), $(elm).data("lng"), $(elm).data("title"), $(elm).data("info"));
			}
		});
		//alert("lat: "+lat+" lng: "+lng);
	});
	$("#deptos").change(function(){
		var tz=$("#tipoZone").find(":selected").val();
		$.pjax.reload({container:"#list_farmacias-grid", url:"'.Url::to(["/site/farmacias"]).'", data:{idp:$(this).val(), tipou:tz}});
		$.post("'.Url::to(["/site/subzonas"]).'",{idz:$(this).val()},function(datos){
			console.log(datos);
			var elm=$("#subZonas");
			elm.find("option").remove();
			elm.append("<option>Seleccione</option>");
			$.each(datos, function(ind, dt) {
				elm.append("<option value="+dt.id+">"+dt.unidadnegocio+"</option>");
			});
		}, "json");
		var lat=$(this).find(":selected").data("lat");
		var lng=$(this).find(":selected").data("lng");
	});
	$("#subZonas").change(function(){
		var lat=$("#deptos").find(":selected").data("lat");
		var lng=$("#deptos").find(":selected").data("lng");
		var tz=$("#tipoZone").find(":selected").val();
		//alert(tz);
		centerMap(lat, lng);
		clearMarkers();
		$.pjax.reload({container:"#list_farmacias-grid", url:"'.Url::to(["/site/farmacias"]).'", data:{idsz:$(this).val(), tipou:tz}});
		/*$.post("'.Url::to(["/site/subzonas"]).'",{idz:$(this).val()},function(datos){
			console.log(datos);
			var elm=$("#subZonas");
			elm.find("option").remove();
			elm.append("<option>Seleccione</option>");
			$.each(datos, function(ind, dt) {
				elm.append("<option value="+dt.id+">"+dt.unidadnegocio+"</option>");
			});
		}, "json");*/
	});
	$("#tipoZone").change(function(){
		var lat=$("#deptos").find(":selected").data("lat");
		var lng=$("#deptos").find(":selected").data("lng");
		var idp=$("#deptos").find(":selected").val();
		//alert(tz);
		centerMap(lat, lng);
		clearMarkers();
		$.pjax.reload({container:"#list_farmacias-grid", url:"'.Url::to(["/site/farmacias"]).'", data:{idp:idp, tipou:$(this).val()}});

	});

	$(document).on("click", "._position_on", function(){
		var p = $(this).parent().parent().position();
		var mc = $("#map_content").offset();
		//alert(mc.top+"  "+mc.left);
		//$("#map").css({"margin-top":p.top});
		$("#map").css({top:mc.top, left:mc.left, "position":"fixed", "max-width":400});
		var lat=$(this).data("lat");
		var lng=$(this).data("lng");
		var title=$(this).data("title");
		var info=$(this).data("info");
		if(lat!=0 || lng!=0)
			centerMap(lat, lng);
		clearMarkers();
		addMarker(lat, lng, title, info);
	});
	', yii\web\View::POS_READY,
    'my-button-handler'
);
$position="lat: -16.526650, lng: -68.109624";
if($lugarId && $lugarId->lugar->latitud!=0 && $lugarId->lugar->latitud!="" && $lugarId->lugar->longitud!=0 && $lugarId->lugar->longitud!="")
	$position="lat: ".$lugarId->lugar->latitud.", lng: ".$lugarId->lugar->longitud;
//$options=yii\helpers\ArrayHelper::map($depto, 'idl', 'nombre_l');
//print_r($unidadnegocio);
$options=yii\helpers\ArrayHelper::map($unidadnegocio, 'id', 'unidadnegocio');
$subZonasList=yii\helpers\ArrayHelper::map($subZonas, 'id', 'unidadnegocio');

$pointOptions=[];
foreach($unidadnegocio as $d){
	$pointOptions[$d->id]=['data-lat'=>$d->lugar->latitud, 'data-lng'=>$d->lugar->longitud];
}
?>
<!--<div class="site-login center">-->
  <div class="section primary-section" id="contact">
  <div class="container">
<div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
<h2>Farmacias</h2>
<p>Encontrará todos nuestros productos en todas las farmacias del país.</p>
</div>
<div class="row">
	<div class="col-md-7">
		<div class="row">
			<div class="col-md-12">
				<p>Seleccione su región: </p>
				<?= Html::dropDownList('deptos', $lugarId->id, $options, ['class'=>'form-control', 'style'=>'width:250px; display: inline-block !important;', 'id'=>'deptos', 'prompt'=>'Seleccione', 'options'=>$pointOptions])?>
				<?= Html::dropDownList('tipo', $tipou, ['Ciudad', 'Provincia'], ['class'=>'form-control', 'style'=>'width:100px; display: inline-block !important;', 'id'=>'tipoZone', 'prompt'=>'Seleccione'])?>
				<?= Html::dropDownList('subZonas', '', $subZonasList, ['class'=>'form-control', 'style'=>'width:250px; display: inline-block !important;', 'id'=>'subZonas', 'prompt'=>'Seleccione'])?><br/>
			</div>

			<div class="col-md-12 table-responsive" style="overflow-y: hidden;">
			<?php yii\widgets\Pjax::begin(['id' => 'list_farmacias-grid'])  ?>
            <?= \yii\grid\GridView::widget([
				'dataProvider' => $dataProvider,
				'tableOptions'=>['id'=>'table_data', 'class'=>'table table-striped table-bordered','data-clat'=>$lugarId->lugar->latitud, 'data-clng'=>$lugarId->lugar->longitud, 'border'=>1],
				//'filterModel' => $searchModel,
				'columns' => [
					//'first_name',
					[
						'attribute'=>'first_name',
						'value'=>function($model){
							return '<span class="map_position" data-lat="'.$model->latitud.'" data-lng="'.$model->longitud.'" data-title="'.$model->first_name.'" data-info="'.$model->address.'">'.$model->first_name.'</span><br/><span class="_position_on glyphicon glyphicon-map-marker"></span> <span class="_address">'.$model->address.'</span>';
						},
						'format'=>'raw'
					],
					[
						'label'=>'Ubicación',
						'value'=>function($model){
							return '<button type="button" class="_position_on" data-lat="'.$model->latitud.'" data-lng="'.$model->longitud.'" data-title="'.$model->first_name.'" data-info="'.$model->address.'"> Ver Mapa<span class="glyphicon glyphicon-map-marker"></span></button>';
						},
						'format'=>'raw'
					],
					//'address',
					//'phone',
				],
			]); ?>
            <?php yii\widgets\Pjax::end(); ?>
			</div>
		</div>
	</div>
	<div class="col-md-5" id="map_content">
		<div id="map" style="height: 400px; width: 100%;" data-clat="" data-clng=""></div>
	</div>
</div>

</div>
</div>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCQsnS0vRgc_bJnBGPVkD5NDayNU2x36N8"></script>
<script>
var map;
var markers=[];
function initMap() {
	var position = {<?= $position ?>};
	map = new google.maps.Map(document.getElementById('map'), {
		zoom: 13,
		center: position,
	});
	<?php
	$data=$dataProvider->getModels();
	$positions=[];
	foreach($data as $key=>$v){
		if($v->latitud != 0 && $v->longitud != 0)
			array_push($positions, '{lat: '.$v->latitud.', lng: '.$v->longitud.'}');
	}
	$points=implode(',', $positions);
	?>
	pointmarkers=[<?= $points?>];
	console.log(pointmarkers);
	for(var i=0; i<pointmarkers.length; i++){
		var marker = new google.maps.Marker({
			position: pointmarkers[i],
			map: map
		});
		markers.push(marker);
	}

}
function centerMap(lat, lng){
	map.setCenter({lat: lat, lng: lng});
}
function addMarker(lat, lng, title, info) {
	var marker = new google.maps.Marker({
          position: {lat:lat, lng:lng},
          map: map
    });
	var infowindow = new google.maps.InfoWindow({
		content: '<h3>'+title+'</h3><p>'+info+'</p>',
		maxWidth: 360
	});
	marker.addListener('click', function() {
		infowindow.open(map, marker);
	});
	markers.push(marker);
}
function clearMarkers() {
	setMapOnAll(null);
}
function setMapOnAll(map) {
	for (var i = 0; i < markers.length; i++) {
		markers[i].setMap(map);
	}
	markers=[];
}
</script>
