<?php
use \yii\helpers\Html;
/**
 * @var $model backend\models\Producto
 * */
$nombresProd = preg_split ( "/[,]+/", $model->nombre_web );
$title = $nombresProd [0];
unset ( $nombresProd [0] );
?>
<?= Html::a('<span class="glyphicon glyphicon-circle-arrow-left"></span> Volver a búsquedas', ['/site/page', 'url'=>'productos'], ['class'=>'btnBack']) ?>
<div id="product-view" class="row">
	<div class="col-md-5 text-center">
		<img src="<?= $model->getImage($model->id) ?>"
			alt="<?= $model->nombre ?>" style="width: 100%;"><br/><br>
	</div>
	<div class="col-md-7">
		<div class="nombre_header">
			<h2 style="color: #fff;"><?= $title ?></h2>
			<?php foreach($nombresProd as $i=>$n){ ?>
				<p style="color: #fff;"><?= $n ?></p>
			<?php } ?>
		</div>
		<div class="infoAdd">
		<?php
	if($model->nuevo==1)
		echo Html::img(Yii::$app->request->BaseUrl.'/images/nuevo1.png', ['class'=>'nuevo', 'alt'=>'Producto nuevo']);
	$receta = "receta2.png";
	if($model->receta==1)
		$receta = 'receta1.png';
	?>
	<!--img src="<?= yii::$app->request->BaseUrl.'/images/'.$receta; ?>" alt="<?= $model->nombre ?>" class="reseta">
	<a class="btn button-sp download_pdf" title="Descargar Informacion"
			href="<?= $model->doc_pdf!=""?\Yii::$app->urlManagerBackend->BaseUrl."/upload/docs/".$model->doc_pdf:"#"; ?>">
			<span class="glyphicon glyphicon-download-alt"></span> Descargar información
		</a-->
	</div>
	<div class="blockCart">
		<?php
		if(!Yii::$app->user->isGuest && (Yii::$app->user->identity->tipo_user==4)){ ?>
			<p class="boxPrice">
				<b><?= $model->getPrecio($model->id, 4) ?> Bs.</b>
			</p>	
		<div class="input-group-d">
			<button class="btn btn-default" type="button">
				<i class="glyphicon glyphicon-minus"></i>
			</button>
			<input type="text" class="form-control" value="1" readonly size="2" id="qtyCart" />
			<button class="btn btn-default" type="button">
				<i class="glyphicon glyphicon-plus"></i>
			</button>
		</div>
		<button class="btn button-sp addcart" type="button"
			data-producto="<?= $model->id ?>">
			<span class="glyphicon glyphicon-shopping-cart"></span> Comprar
		</button>
		<?php }
		else { ?>
			<a class="btn button-sp" href="<?= \yii\helpers\Url::to(['site/login']) ?>">
				<span class="glyphicon glyphicon-shopping-cart"></span> Comprar
			</a>
		<?php } ?>
		
	</div>
		<div class="panel-group" id="accordion">
	<?php
foreach ( $listAcdn as $key => $at ) {
		// print $model->id.", ".$at->id."";
		$attributesAdd = $model->getAtributesExtras ( $model->id, $at ["id"] );
		if (count ( $attributesAdd ) > 0) {
			?>
      <div class="panel panel-default">
				<a data-toggle="collapse" data-parent="#accordion" href="#collapse<?= $at["id"] ?>">
					<div class="panel-heading">
						<h4 class="panel-title">
			            	<?= $at["titulo"] ?>
			          	</h4>
					</div>
				</a>
				<div id="collapse<?= $at["id"] ?>"
					class="panel-collapse collapse <?= $key==0?'in':'' ?>">
					<div class="panel-body" style="text-align: justify;">
			<?php
			foreach ( $attributesAdd as $k => $atr ) {
				$line = '<p>' . str_replace ( '\r\n', '<br style="padding-top:20px;"/>', $atr ["descripcion"] ) . '</p>';
				print $line;
			}
			?>
		  </div>
				</div>
			</div>
	  <?php

}
	}
	?>
    </div>
	</div>
</div>
<div class="row">
<?php

foreach ( $listAcdnNot as $key => $at ) {
	// print $model->id.", ".$at->id."";
	$attributesAdd = $model->getAtributesExtras ( $model->id, $at ["id"] );
	if (count ( $attributesAdd ) > 0) {
		?>
	<div class="col-md-6">
		<h4 class="panel-title">
			<b><?= ucfirst($at["titulo"]) ?></b>
		</h4>
		<div class="panel-body" style="padding-left: 0px;">
			<?php
		foreach ( $attributesAdd as $k => $atr ) {
			$line = '<p>' . str_replace ( '\r\n', '<br style="padding-top:20px;"/>', $atr ["descripcion"] ) . '</p>';
			print $line;
		}
		?>
		</div>
	</div>
	<?php

}
}
?>
</div>
