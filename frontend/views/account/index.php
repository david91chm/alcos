<?php
use backend\models\Banner;

/**
 * @var $user \backend\modules\user\models\User
 */
$this->title = "Perfil: " . $user->persona->first_name;
if ($user->persona->latitud != "" && $user->persona->longitud != "") {
	$position = "lat: " . $user->persona->latitud . ", lng: " . $user->persona->longitud;
} else {
	$position = "lat: -16.526650, lng: -68.109624";
}
$pr = new \backend\models\Promocion();
$listPromo = $pr->getActivePromos();
$this->registerJs('
	', yii\web\View::POS_READY, 'my-button-handler');
$items = Banner::find()->andWhere(['tipo'=>'web'])->all();
?>
<div class="row">
	<div class="col-md-12">
		<h1>BIENVENIDOS <?= $user->persona->razon_social ?> </h1>
		<p><?= $user->persona->address ?></p>
	</div>
	<div class="col-md-12">
		<div id="carousel-example-generic" class="carousel slide"
			data-ride="carousel">
			<!-- Indicators -->
			<ol class="carousel-indicators">
				<?php
				$cc = 0;
				foreach ($listPromo as $value) {
					if($value["bannerpromo"]!=""){ ?>
					<li data-target="#carousel-example-generic" class="<?= $cc==0?"active":"" ?>" data-slide-to="<?= $cc ?>"></li>
				<?php $cc++; }
				}
				foreach ($items as $key=>$item){ ?>
					<li data-target="#carousel-example-generic" class="<?= $cc==0?"active":"" ?>" data-slide-to="<?= $cc ?>"></li>
				<?php $cc++; } ?>
			</ol>

			<!-- Wrapper for slides -->
			<div class="carousel-inner" role="listbox">
				<?php
				$cc = 0;
				foreach ($listPromo as $value) {
					if($value["bannerpromo"]!=""){ ?>
					<div class="item <?= $cc==0?"active":"" ?>">
						<img src="<?= Yii::$app->urlManagerBackend->baseUrl."/upload/promo/".$value["bannerpromo"] ?>" alt="...">
						<div class="carousel-caption"></div>
					</div>
				<?php $cc++; }
					}
				foreach ($items as $key=>$item){ ?>
				<div class="item <?= $cc==0?"active":"" ?>">
					<img src="<?= Yii::$app->urlManagerBackend->baseUrl."/media/banner/".$item->imagen_path ?>" alt="...">
					<div class="carousel-caption"></div>
				</div>
				<?php $cc++;  } ?>
			</div>

			<!-- Controls -->
			<a class="left carousel-control" href="#carousel-example-generic"
				role="button" data-slide="prev"> <span
				class="glyphicon glyphicon-chevron-left" aria-hidden="true"></span>
				<span class="sr-only">Previous</span>
			</a> <a class="right carousel-control"
				href="#carousel-example-generic" role="button" data-slide="next"> <span
				class="glyphicon glyphicon-chevron-right" aria-hidden="true"></span>
				<span class="sr-only">Next</span>
			</a>
		</div>
		&nbsp;
		<br/>
		<div class="">
			<p class="alert alert-info">Las entregas se realizarán en un lapso de
			24 horas de lunes a sábado.</p>
		</div>
		
		<?php if(count($listPromo)>0){ ?>
		<h3>PROMOCIONES VIGENTES</h3>
		<table class="table">
			<thead>
				<tr>
					<th>Tipo</th>
					<th>Fecha de Inicio</th>
					<th>Fecha de término</th>
					<th>Descripción</th>
				</tr>
			</thead>
			<tbody>
			<?php
			foreach ($listPromo as $key => $pr) {
				?>
				<tr>
					<?php
				$fi = new \DateTime($pr["fIni"]);
				$ff = new \DateTime($pr["fFin"]);
				$imgTipo = 'icon_promo.png';
				if ($pr["tipoCondicion"] == 1)
					$imgTipo = 'promo_desc.png';
				else if ($pr["tipoCondicion"] == 3)
					$imgTipo = 'promo_regalo.png';
				else if ($pr["tipoCondicion"] == 4)
					$imgTipo = 'promo_producto.png';
				?>
					<td><img alt="Promociones"
						src="<?= Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgTipo ?>"
						width="50"></td>
					<td><?= $fi->format('d/m/Y H:i') ?></td>
					<td><?= $ff->format('d/m/Y H:i') ?></td>
					<td><?= $pr["descripcion"] ?></td>
				</tr>
			<?php } ?>
			</tbody>
		</table>
		<?php } ?>
	</div>
</div>
<!--<div class="row">
	<a href="#" type="btn" class="btn button-sp">Estudios Médicos</a>
</div>-->
