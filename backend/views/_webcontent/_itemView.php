<?php
use \yii\helpers\Html;
/**
 * @var $model \backend\models\Producto
 * */
$listAtributos=\backend\models\Atributos::find()->where("atributo_id IS NULL ")->all();
$t=explode(',', $model->nombre_web);
$model->titulo1=isset($t[0])?$t[0]:'';
$model->titulo2=isset($t[1])?$t[1]:'';

$price = '';
$precio = $model->getPrecio($model->id);
if($precio)
	$price = '<b>Bs.'.$precio.'</b>';
//print_r($listAtributos);
?>
<div class="thumbnail">
	<div class="nombre_header">
		<h2 style="color:#fff;"><?= $model->titulo1 ?></h2>
		<p style="color:#fff;"><?= $model->titulo2 ?></p>
	</div>
	<?php
	if($model->nuevo!=0)
		echo Html::img($model->getDist($model->nuevo, 1), ['class'=>'nuevo', 'alt'=>'Producto nuevo']);
	$receta = "receta2.png";
	if($model->receta==1)
		$receta = 'receta1.png';
	?>
	<img src="<?= yii::$app->request->BaseUrl.'/images/'.$receta; ?>" alt="<?= $model->nombre ?>" class="reseta">
	<img src="<?= Yii::$app->request->BaseUrl ?>/images/fondo_vacio.png" alt="<?= $model->nombre ?>" style="background-color:transparent; background-position: center; background-repeat: no-repeat; background-size: contain; background-image: url('<?= $model->getImage($model->id) ?>')">

	<p class="footer_prod">
		<?= $price ?>
	</p>

	<div class="row more show_hide" style="padding-left:30px;">
		<!--<a class="btn button-sp" href="<?= $model->doc_pdf!=""?\Yii::$app->urlManagerBackend->BaseUrl."/upload/docs/".$model->doc_pdf:"#"; ?>">
			<p style="font-size:50px;">+</P>
		</a>-->
		<button title="Más información" class="btn button-sp info" data-href="<?= \Yii::$app->urlManagerFrontend->createUrl(["/site/detalle", "id"=>$model->id]); ?>">
			<span class="glyphicon glyphicon-plus"></span> Ver más
		</button>
		<?php
		if(!Yii::$app->user->isGuest && (Yii::$app->user->identity->tipo_user==4)){?>
			<button title="Añadir al carrito" class="btn button-sp addcart" data-producto="<?= $model->id ?>">
				<span class="glyphicon glyphicon-shopping-cart"></span> Comprar
			</button>
		<?php }
		else{ ?>
		<a title="Añadir al carrito" class="btn button-sp" href="<?= \yii\helpers\Url::to(['site/login']) ?>">
			<span class="glyphicon glyphicon-shopping-cart"></span> Comprar
		</a>
		<?php } ?>

	</div>
	<div class="mask"></div>
</div>
