c<?php
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ListView;
use yii\widgets\Pjax;

yii\jui\DatePicker::widget(['name' => 'attributeName']);

$url=Yii::$app->request->getQueryParam("url");
$naturalcosId=9;
$search=isset($_GET["search"])?$_GET["search"]:null;
$attributes=[];
$sintomas=[];
if(strlen($search)>0){
	$text='%'.$search.'%';

	$sql="SELECT DISTINCT(producto_id) producto FROM alcos_tiene WHERE descripcion LIKE :text";
	$d=Yii::$app->db->createcommand($sql);
	$d->bindParam(":text", $text);
	$attributes=$d->queryColumn();

	$sql="SELECT DISTINCT(p.producto_id) producto FROM alcos_sintomas s INNER JOIN alcos_pertenece p ON s.id=p.sintomas_id WHERE s.nombre_sintoma LIKE :text";
	$d=Yii::$app->db->createcommand($sql);
	$d->bindParam(":text", $text);
	$sintomas=$d->queryColumn();
}
if(isset($_GET["ids"])){
	//print $_GET["ids"]."+++++++++++++++++++++++++++";
	$sql="SELECT DISTINCT(p.producto_id) producto FROM alcos_pertenece p WHERE p.sintomas_id=:ids";
	$d=Yii::$app->db->createcommand($sql);
	$d->bindParam(":ids", $_GET["ids"]);
	$sintomas=$d->queryColumn();
	//print_r($sintomas);
}
if(isset($_GET["idps"])){
	$sintomas=explode(",",$_GET["idps"]);
}

$searchModel = new \backend\models\search\ProductoSearch();
$searchModel->clase_id=$naturalcosId;
$dataProvider = $searchModel->searchWeb(Yii::$app->request->queryParams, $search);
//$dataProvider->query->orFilterWhere(['in', 'id', $attributes]);
$dataProvider->query->andFilterWhere(['in', 'id', $sintomas]);
$dataProvider->query->orderBy(['nombre_web'=>SORT_ASC]);
$dataProvider->query->andFilterWhere(['publicar'=>1]);
$dataProvider->pagination->pageSize=9;

$clase=new \backend\models\Clase;
$model=$clase->findOne($naturalcosId);
$classQuery=$clase->find();
//$classQuery->andWhere('clase_id IS NULL');
$classQuery->andFilterWhere(['=', 'clase_id', $naturalcosId]);
//$classQuery->andFilterWhere(['=', 'subclase_id', $naturalcosId]);
$clases=$classQuery->all();
//$textSearch="";

//$pagination->params=['#'=>'portfolio'];
//$pagination->route=\yii\helpers\Url::to('/site/productos');
$this->registerJs("
	$(document).on('click', '.addcart', function(){
		//alert($(this).data(\"producto\"));
		var qty = 1;
		if($('#qtyCart').length>0)
			qty = $('#qtyCart').val();
		$.post('".Url::to(["/account/cart"])."', {producto_id:$(this).data(\"producto\"), cantidad:qty}, function(d){
			var cmodal = $('#modalAddCart');
			if(d>=1){
				$('#button_dmc_cart').find('a #qty-cart').text(d);
				cmodal.find('.modal-body > div > span').attr('class', 'glyphicon glyphicon-ok-sign');
				cmodal.find('.modal-body > div').text('El producto fue agregado correctamente!');
				cmodal.find('.modal-body > div').attr('class', 'alert alert-success');
				//alert('Agregado al Carrito');
			}
            else{
				cmodal.find('.modal-body > div > span').attr('class', 'glyphicon glyphicon-remove-sign');
				cmodal.find('.modal-body > div').text(d);
				cmodal.find('.modal-body > div').attr('class', 'alert alert-danger');
			}
               // alert(d);
			cmodal.modal('show', {keyboard: true});
			//$('body').removeClass('modal-open');
			//$('.modal-backdrop').remove();
			$('.modal-backdrop').css(\"display\", \"none\");
			setTimeout(function(){
				cmodal.modal('hide');
			}, 3000);
		});
	});

	$('.menu_left_dmc .filter').click(function(){
		//alert($(this).data('filter'));
		var clase_id=$(this).data('filter');
		//$.pjax.reload({container:'#producto-grid'});
		$.pjax.reload({container: '#producto-grid', url:'".Url::to([Yii::$app->controller->getRoute(), 'url'=>Yii::$app->request->get('url')])."', data:{'ProductoSearch[subclase_id]':clase_id}});
	});
	$(document).on('click', '.thumbnail .more .button-sp', function(e){
		/*$.post($(this).attr('href'), function(d){
			$('#producto-grid').html(d);
		});*/
		$('#producto-grid').load($(this).data('href'));
		return false;
	});
	$(document).on('click', '.download_pdf', function(e){
		/*if($(this).attr('href')!='#')
			window.open($(this).attr('href'), '_blank', 'height=600,width=1024');*/
		return false;
	});
	$('#buscador_dmc').submit(function(event){
		event.preventDefault();
		var text=$('#search_text').val();
		//alert(text);
		//if(text!='')
			$.pjax.reload({container: '#producto-grid', data:{search:text}});
		return false;
	});
	$.widget( 'custom.catcomplete', $.ui.autocomplete, {
      _create: function() {
        this._super();
        this.widget().menu( 'option', 'items', '> :not(.ui-autocomplete-category)' );
      },
      _renderMenu: function( ul, items ) {
        var that = this,
          currentCategory = '';
        $.each( items, function( index, item ) {
          var li;
          if ( item.category != currentCategory ) {
            ul.append( '<li class=\'ui-autocomplete-category\'>' + item.category + '</li>' );
            currentCategory = item.category;
          }
          li = that._renderItemData( ul, item );
          if ( item.category ) {
			  var text=item.label;
			  li.attr( 'aria-label', item.category + ' : ' + text.substring(0, 50) );
          }
        });
      }
    });
	$( '#search_text' ).catcomplete({
		source: '".Url::to(['/site/buscar', 'idnt'=>$naturalcosId])."',
		minLength: 2,
		select: function(e, ui){
			//$('#idbsq').val(ui.item.id);
			$('#search_text').val('');
			//e.preventDefault();
			if(ui.item.id){ //producto id
				$.pjax.reload({container: '#producto-grid', url:'".Url::to([Yii::$app->controller->getRoute(), 'url'=>$url])."', data:{'ProductoSearch[id]':ui.item.id}});
			}
			else if(ui.item.ids){ //sintoma id
				$.pjax.reload({container: '#producto-grid', url:'".Url::to([Yii::$app->controller->getRoute(), 'url'=>$url])."', data:{ids:ui.item.ids}});
			}
			else if(ui.item.idps){ //productos id
				$.pjax.reload({container: '#producto-grid', url:'".Url::to([Yii::$app->controller->getRoute(), 'url'=>$url])."', data:{idps:ui.item.idps}});
			}
		}
	});
$(document).on('click', '.btnBack', function(){
	//alert(window.location.href);
	$(this).attr('href', window.location.href);
});
	", yii\web\View::POS_READY,
    'my-button-handler'
);
?>
<style>
.buscador > input[type=text] {
	width: 100%;
	border: 2px solid #ccc;
	border-radius: 4px;
	font-size: 16px;
	/* background-color: white; */
	/* background-image: url(images/search.png); */
	/* background-position: 10px 12px; */
	/* background-repeat: no-repeat; */
	padding: 12px 20px 12px 20px;
	-webkit-transition: width 0.4s ease-in-out;
	transition: width 0.4s ease-in-out;
}
.menu_left_dmc li a {
    display: block;
    padding: 12px;
    font-size: 14px;
    border: 2px solid #fff;
    background-color: #86b235 !important;
    border-radius: 30px;
	}
	#portfolio-grid .col-md-4 .thumbnail .nombre_header {
	    border-radius: 18px;
	    background-color: #86b235;
	    padding: 5px 15px;
			color: #fff;
	}
	#portfolio-grid .col-md-4 .thumbnail .nombre_header h2 {
			color: #fff;
	}
	#portfolio-grid .col-md-4 .thumbnail>.footer_prod b {
    float: right;
    margin-right: 2px;
    display: inline-block;
    width: 70px;
    background-color: #86b235;
    text-align: center;
    border-radius: 8px;
    padding: 5px 2px;
		color:#fff;
}
.ui-autocomplete-category{
text-transform: capitalize !important;
}
.ui-menu .ui-menu-item {
    font-size: 12px !important;
    text-transform: uppercase !important;
   }

	 @media (max-width:800px) {
	 	/*VERTICAL MENU*/
	 	nav.vertical{
	 	  position:relative;
	 	}

	 	/* ALL UL */
	 	nav.vertical ul{
	 	  list-style: none;
	 	  padding-left:0px;

	 	}
	 	/* ALL LI */
	 	nav.vertical li{
	 	  position:relative;
	 		padding-left:0px;

	 	}
	 	/* ALL A */
	 	nav.vertical a{
	 	  display:block;
	 	  color:#eee;
	 	  text-decoration:none;
	 	  padding:10px 15px;
	 	  transition:0.2s;
	 	}
	 	/* ALL A HOVER */
	 	nav.vertical ul > li > a{
	 	color:#000;
	 	border-radius: 20px;
	 	}

	 	nav.vertical li > a{
	 	color:#000;
	 	}
	 	nav.vertical li:hover > h4{
	 	  background:#ddd;
	 		color: #000;
	 		border: 1px solid #ddd;
	 			border-radius: 20px;
	 			padding: 15px;
	 	}

	 	/* INNER UL HIDE */
	 	nav.vertical ul ul{
	 	 /* padding-left:20px;*/
	 	  transition: max-height 0.2s ease-out;
	 	  max-height:0;
	 	  overflow:hidden;
	 	}
	 	/* INNER UL SHOW */
	 	nav.vertical li:hover > ul{
	 	  max-height:500px;
	 	  transition: max-height 0.25s ease-in;
	 	}
	 	nav.vertical ul > li > h4{
	 		border: 1px solid #86b235;
	 	    border-radius: 20px;
	 	    padding: 15px;
	 	}

	 }


</style>
<div class="section primary-section " id="portfolio">
	<div class="container-fluid" style="padding-left: 40px; padding-right: 50px;">
		<div class="row text-center" style=" border-bottom: 1px solid #ddd; margin-bottom:20px;">
			<h1>Naturalcos</h1>
			<p>GRUPO ALCOS S.A. le ofrese los mejores productos natuales para el bienestar de su salud.</p>
			<?php /*print_r(\yii::$app->getRequest()->getQueryParams("url"));*/ ?>
		</div>
<div class="row">
	<div class="col-md-3" style="padding-right: 60px;" >
		<!--<div class="row" style="margin-bottom:15px;">
			<div class="col-md-12 text-center">
					<h4>Mostrar productos por:</h4>
			</div>
		</div>-->


		<nav class="vertical">
			<ul style="padding-left: 0px;">
				<li style="list-style-type:none;"><h4 class="text-center">Mostrar producto por:</h4>
					<ul class="nav menu_left_dmc">
					<!--	<li class="filter active" data-filter="all">
							<a style="color:#fff;"ref="<?= Url::to(['index', '#'=>'portfolio']) ?>"><b>
							<span class="glyphicon glyphicon-option-vertical"></span> <?= $model->nombre ?></b> </a>
						</li>-->
						<?php foreach($clases as $key=>$c){ ?>
						<li class="filter" data-filter="<?= $c->id ?>">
							<!--<a  href="#noAction"><?= $c->nombre ?><?= Url::to(['/site/index', 'id_clase'=>$c->id, '#'=>'portfolio']) ?></a>-->
							<a style="color:#fff;" data-id="<?= $c->id ?>"><b> <img src="<?= $c->getImage($c->icon_clase) ?>"  style="width:25px">  <span style="padding-left:10px;"><?= $c->nombre ?></span>
								<span class="glyphicon glyphicon-menu-right" style="font-size:18px; float:right; font-weight:bold"></span></b>
							</a>
						</li>
						<?php } ?>
					</ul>
				</li>
			</ul>
		</nav>


		<?php
		if(!Yii::$app->user->isGuest && (Yii::$app->user->identity->tipo_user==4 || Yii::$app->user->identity->tipo_user==5)){?>
		<div class="text-center">
			<?php $data = \backend\models\Files::find()->andWhere(['category'=>1, 'publicar'=>1])->orderBy(['id'=>SORT_DESC])->one();
			if($data){ ?>
			<h4 style="margin-left:23px; color:#fdb913"><b>CATÁLOGO DE PRODUCTOS / LISTA DE PRECIOS</b> </h4>
			<a href="<?= $data->fileUrl ?>" target="_blank"><img src="<?= Yii::$app->request->BaseUrl ?>/images/catalogo_fin.png" alt="" style="width:250px;"></a>
			<?php } ?>
		</div>
		<?php } ?>


		<nav class="vertical">
			<ul style="padding-left: 0px;">
				<li style="list-style-type:none;"><h4 class="text-center">Servicios</h4>
					<ul class="nav menu_left_buttons text-center">
						<!--li class="filter">
							<a  title="Ver Médicos" style="color:#fff;" href="<?= Url::to(['/site/medicos'])?>" data-id="0"><b><img src="<?= Yii::$app->request->BaseUrl ?>/images/b3.png" alt="" style="width:20px;"> CLUB MEDIALCOS</b> </a>
						</li-->
						<?php $vadem = \backend\models\Files::find()->andWhere(['category'=>0, 'publicar'=>1])->orderBy(['id'=>SORT_DESC])->one();
						if($vadem){ ?>
						<li class="filter active">
							<a href="<?= $vadem->fileUrl ?>" target="_blank" title="Ver Vademecum" style="color:#fff;" data-id="0"><img src="<?= Yii::$app->request->BaseUrl ?>/images/b1.png" alt="" style="width:20px;"> VER VADEMECUM</a>
						</li>
						<?php } ?>
					</ul>
		    </li>
		  </ul>
		</nav>

	</div>
	<div class="col-md-9">
		<form style="padding-bottom: 25px;" class="buscador" id="buscador_dmc" action="<?= Url::to(['/site/index', 'id_clase'=>'', '#'=>'portfolio']) ?>">
			<input type="text" name="search" id="search_text" placeholder="Buscar medicamento o síntoma...">
		</form>
		<?php Pjax::begin(['id' => 'producto-grid']); ?>
		<?= ListView::widget([
				'id'=>'portfolio-grid',
				'options'=>['class'=>'list-view row thumbnails'],
				'dataProvider' => $dataProvider,
				'itemOptions' => ['class' => 'col-md-4 mix'],
				'itemView' => function ($model, $key, $index, $widget) {
					return $this->render('_itemView', ['model'=>$model]);
				},
				//'itemView'=>'_itemView',
			]) ?>
		<?php Pjax::end(); ?>
		<!--<div id="portfolio-grid" class="row thumbnails" >-->
			<?php
			/*foreach($productos as $key=>$prod){ ?>
			<div class="col-md-4 mix clase_<?= $prod->clase_id ?>">
				<div class="thumbnail">
					<img src="<?= $prod->getImage($prod->id) ?>" alt="<?= $p->nombre ?>">
					<p style="text-align:right; margin-top:-55px; margin-right:15px;">
						<b><?= $p->getPrecio($p->id) ?> (Bs.)</b><br/>
						<img style="width:40px;" src="<?= yii::$app->request->BaseUrl.'/images/'.($prod->receta==0?'receta2.png':'receta1.png'); ?>" alt="<?= $p->nombre ?>">
					</p>
					<!--<a href="#single-project" class="more show_hide" rel="#<?= $prod->codigo ?>">
						<i class="icon-plus"></i>
					</a>-->
					<h3 style="color:#000;font-size:16px;"><?= $prod->nombre ?></h3>
					<!--<div class="mask"></div>-->
				</div>
			</div>
			<?php }*/ ?>
		<!--</div>-->
	</div>
</div>
	</div>
</div>
