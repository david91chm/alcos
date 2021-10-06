<?php
use yii\helpers\Url;
$search=null;
$id_clase=null;
$searchModel = new \backend\models\search\ProductoSearch();
$dataProvider = $searchModel->search(Yii::$app->request->queryParams, $search);

$clases=\backend\models\Clase::find()->andWhere('clase_id IS NULL')->all();
//$textSearch="";
$prodIds=[];
if($search){
	$sql="SELECT tn.alcos_productos_id FROM tiene tn INNER JOIN sintomas sn ON tn.alcos_sitomasRelacionados_id=sn.id WHERE sn.sintoma LIKE :textSearch GROUP BY tn.alcos_productos_id";
	$texto="%".$search."%";
	$d=Yii::$app->db->createCommand($sql);
	$d->bindParam(":textSearch", $texto);
	$prodIds=$d->queryColumn();
	//print_r($prodIds);
}
//$ins
$query = \backend\models\Producto::find();
$query->andFilterWhere(['like', 'nombreProducto', $search]);
$query->andFilterWhere(['clase_id' => $id_clase]);
if($prodIds)
	$query->orWhere(['in', 'id', $prodIds]);
//->select('clase.*, productos.*')
//->innerJoin('clase', 'productos.clase_id=clase.id');

$pagination = new \yii\data\Pagination(['totalCount' => $query->count(), 'pageSize'=>12]);
//$pagination->params=['#'=>'portfolio'];
//$pagination->route=\yii\helpers\Url::to('/site/productos');
$this->registerJs("
	$('.addcart').click(function(){
		//alert($(this).data(\"producto\"));
		$.post('".Url::to(["/site/addcart"])."', {producto_id:$(this).data(\"producto\"), cantidad:1}, function(d){
			if(d)
				alert('Agregado al Carrito');
		});
	});
	", yii\web\View::POS_READY,
    'my-button-handler'
);
$productos = $query->offset($pagination->offset)
->limit($pagination->limit)
->all();
?>
<!-- Portfolio section start -->
        <div class="section primary-section " id="portfolio">
            <div class="container-fluid">
                <div class="container title" id="focus_search_dmc">
                    <h1>Nuestros Fármacos</h1>
                    <p>GRUPO ALCOS S.A. le ofrece una variedad de productos para el bienestar de su salud</p>
                </div>
				<div class="col-md-3">
					<h4 style="margin-left:23px">Mostrar productos por:</h4>
					<ul class="nav menu_left_dmc">
						<li class="filter active" data-filter="all">
							<a  style="color:#fff;" href="<?= Url::to(['productos']) ?>"><b> <span class="glyphicon glyphicon-option-vertical"></span> TODOS LOS PRODUCTOS</b> </a>
						</li>
						<?php foreach($clases as $key=>$c){ ?>
						<li class="filter " data-filter="clase_<?= $c->id ?>">
							<!--<a  href="#noAction"><?= $c->nombre ?></a>-->
							<a  style="color:#fff;"  href="<?= Url::to(['/site/productos', 'id_clase'=>$c->id]) ?>"><b> <img src="<?= Yii::$app->request->baseUrl."/images/".$c->icon_clase ?>"  style="width:25px">  <span style="padding-left:10px;"><?= $c->nombre ?></span><span class="icon-angle-right" style="font-size:18px; float:right; font-weight:bold"></span></b></a>
						</li>
						  <?php } ?>
					</ul>
					<div class="text-center">
						<h4 style="margin-left:23px; color:#fdb913"><b>CATÁLOGO</b> </h4>
						<a href="images/catalogo.pdf" target="_blank"><img src="images/catalogo.png" alt="" style="width:200px;"></a>
					</div>
				</div>
                <div class="col-md-9">
                    <form class="buscador" id="buscador_dmc" action="<?= Url::to(['/site/productos', 'id_clase'=>$c->id]) ?>">
                          <input type="text" name="search" placeholder="Buscar medicamento o síntoma...">
                    </form>
					<div id="single-project" >
						<?php foreach($productos as $key=>$p){ ?>
							<div id="<?= $p->codigo ?>" class="toggleDiv row-fluid single-project">

									<div class="project-description">
										<div class="project-title clearfix">
											<h3 style="font-size:20px"><?= $p->nombre ?></h3>
											<span class="show_hide close">
												<i class="icon-cancel"></i>
											</span>
										</div>

										<div class="span4 centered ">
											  <img src="<?= $p->getImage($p->id) ?>" style="width:200px" alt="project 1" />
											  <p style="text-align:right; margin-top:-55px; margin-right:15px;"><img style="width:40px;" src="<?= yii::$app->request->BaseUrl.'/images/'.($p->receta==0?'receta2.png':'receta1.png'); ?>" alt="project 1"></p>
										</div>
										<div class="row-fluid">
										  <div class="col-md-7">
											<div class="project-info">
												<div>
													<p>* Este producto se adquiere <?= $p->receta==0?'sin':'con'; ?> receta médica</p>
												</div>
												<?php if(isset($p->propiedades)){ ?>
												<div><b style="color:#fdb913; font-size:18px;">Fórmula:</b>
													<p><?= $p->formula ?></p>
													<!--<p>Metronidazol - 500mg.<?= $p->formula ?></p>-->

												</div>
												<?php } ?>
												<?php if(isset($p->propiedades)){ ?>
												<div>
												  <b style="color:#fdb913; font-size:18px;">Propiedades:</b>
												   <p><?= $p->propiedades ?></p>
												   <!--<p><?= substr ($p["propiedades"],  0, 50); ?></p>-->
												   <!--<p><?= $p->propiedades ?>Antiprotozario <br>
														 Tricomonicida <br>
														 Amebicida</p>-->
												</div>
												<?php } ?>
												<?php if(isset($p->descripcion)){ ?>
												  <div style="color:#fdb913; font-size:18px;"> <b>Indicaciones:</b>
													<!--<p><?= $p->descripcion ?></p>-->
													<p><?= substr ($p["descripcion"],  0, 50); ?><a href="<?= Yii::$app->request->BaseUrl."/pdf/#";?>" target="_blank">..<span style="color:#fdb913;">Ver mas</span></a></p>
												  </div>
												<?php } ?>
											  </div>


										  </div>
										  <div class="span2 text-center" >
											<img src="<?= Yii::$app->request->BaseUrl; ?>/images/vit.png" style="width:50px;" >
											<br>
											<br>
											<br>
											<div style="border: 1px solid #fdb913; background: #fdb913;  padding: 20px; border-radius: 15px; color: #fff; font-size: 22px;"><?= $p->getPrecio($p->id) ?> (Bs.)
											</div>

										  </div>
										</div>
										<br>
										  <div class="row-fluid">

											<?php if(isset($p->pdf)){ ?>
											<div class="span6" align="right">
												<center><a class="button button-sp" href="<?= Yii::$app->request->BaseUrl."/pdf/".$p->pdf;?>"  download="Alcos"><span class="glyphicon glyphicon-cloud-download"></span> Descargar Información</a></center>
												<!--<button  class="button button-sp" href="<?= $p->pdf ?>"><span class="glyphicon glyphicon-cloud-download"></span> Descargar Información</button>-->
											</div>
											<?php } ?>
											<div class="span6"  align="left">
												<center><a class="button button-sp addcart" href="<?= Url::to('#') ?>" data-producto="<?= $p->id ?>"><span class="glyphicon glyphicon-shopping-cart"></span> Añadir al carrito</a></center>
												 <!--<center><button class="button button-sp" href="<?= Url::to(['site/pedidos']) ?>"> <span class="glyphicon glyphicon-shopping-cart"></span> Añadir al carrito</button></center>-->
											</div>
										  </div>
									</div>

							</div>
						<?php } ?>
                    </div>
					<ul id="portfolio-grid" class="thumbnails row" >
						<?php foreach($productos as $key=>$prod){ ?>
						<li class="col-md-4 mix clase_<?= $prod->clase_id ?>">
							<div class="thumbnail">
								<img src="<?= $prod->getImage($prod->id) ?>" alt="project 1">
								<p style="text-align:right; margin-top:-55px; margin-right:15px;"><img style="width:40px;" src="<?= yii::$app->request->BaseUrl.'/images/'.($prod->receta==0?'receta2.png':'receta1.png'); ?>" alt="project 1"></p>
								<a href="#single-project" class="more show_hide" rel="#<?= $prod->codigo ?>">
									<i class="icon-plus"></i>
								</a>
								<h3 style="color:#000;"><?= $prod->nombre ?></h3>

								<div class="mask"></div>
							</div>
						</li>
						<?php } ?>
					</ul>
                    <div class="page_alcos">
						<?= \yii\widgets\LinkPager::widget([
							'pagination' => $pagination,
							]); ?>
                    </div>
                </div>
            </div>
        </div>