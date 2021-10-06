<?php

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \frontend\models\SignupForm */
use yii\helpers\Html;
use yii\helpers\Url;
use yii\bootstrap\ActiveForm;
use yii\widgets\Pjax;
$uid = Yii::$app->user->identity->id;
$un = \backend\models\Unidadnegocio::getUnidadNegocio($uid, false);
//print_r($un);
$this->title = 'Carrito de Compras';
$this->params ['breadcrumbs'] [] = $this->title;
$this->registerJs ( '
	var elmQty;
	$(document).on("change", ".cant_prod", function(){
		elm = $(this);
		$("#btn_updateCart").prop("disabled", false);
		$(".cant_prod").prop("disabled", true);
		//$(this).prop("disabled", false);
		//console.log(elm.siblings());

		var idp=elm.attr("id");
        var cant=parseInt(elm.val());
        var precio=Number(elm.data("precio"));
        var cantAnt=Number(elm.data("cant"));
        //alert(precio);
		console.log("producto_id:"+idp+", cantidad:"+cant+", _csrf-frontend:' . Yii::$app->request->csrfToken . '");
        $.post("' . Url::to ( [	"/account/cart"] ) . '", {producto_id:idp, cantidad:cant, "_csrf-frontend":"' . Yii::$app->request->csrfToken . '"}, function(resp){
			var addCart = parseInt(resp);
			var cmodal = $("#modalAddCart");
            if(addCart>0){
				$.pjax.reload({container:"#gridAjax"});
                /*elm.attr("data-cant", cant);
				$(".cant_prod").prop("disabled", false);
                elm.parent().next().find(".subtotal").text((precio*cant));*/
				cmodal.find(".modal-body > div > span").attr("class", "glyphicon glyphicon-ok-sign");
				cmodal.find(".modal-body > div").text("Actualizado correctamente!");
				cmodal.find(".modal-body > div").attr("class", "alert alert-success");
            }
            else{
                cmodal.find(".modal-body > div").text(resp);
				cmodal.find(".modal-body > div").attr("class", "alert alert-danger");
                elm.val(1);
				$(".cant_prod").prop("disabled", false);
            }
			cmodal.modal("show");
			setTimeout(function(){
				location.reload();
				cmodal.modal("hide");
			}, 3000);
        });
	});

	$(document).on("change", "#aceptSend", function(){
		if($(this).is(":checked"))
			$("#btn_checkout").prop("disabled", false);
		else
			$("#btn_checkout").prop("disabled", true);
	});
	
	$(".button_addcart").click(function(){
        var elm = $(this);
        var idp=elm.prev().attr("id");
        var cant=parseInt(elm.prev().val());
        var precio=Number(elm.prev().data("precio"));
        var cantAnt=Number(elm.prev().data("cant"));
        //alert(precio);

        $.post("' . Url::to ( [ "/account/cart" ] ) . '", {producto_id:idp, cantidad:cant, "_csrf-frontend":"' . Yii::$app->request->csrfToken . '"}, function(resp){
            if(resp==1){
                elm.prev().attr("data-cant", cant);
                alert("Actualizado");
                elm.parent().next().find(".subtotal").text((precio*cant));
            }
            else{
                alert(resp);
                elm.prev().val(cantAnt);
            }
        });
    });
	$("#btn_updateCart").click(function(){
        var elm = elmQty;

        var idp=elm.attr("id");
        var cant=parseInt(elm.val());
        var precio=Number(elm.data("precio"));
        var cantAnt=Number(elm.data("cant"));
        //alert(precio);
		//console.log("producto_id:"+idp+", cantidad:"+cant+", _csrf-frontend:' . Yii::$app->request->csrfToken . '");
        $.post("' . Url::to ( [	"/account/cart"] ) . '", {producto_id:idp, cantidad:cant, "_csrf-frontend":"' . Yii::$app->request->csrfToken . '"}, function(resp){
            if(resp=="Agregado al carrito"){
                elm.attr("data-cant", cant);
				$(".cant_prod").prop("disabled", false);
                alert("Actualizado");
                elm.parent().next().find(".subtotal").text((precio*cant));
            }
            else{
                //alert(resp);
				alert("Si Error");
                elm.prev().val(cantAnt);
            }
        });
    });
$(\'[data-toggle="tooltip"]\').tooltip({
    animated: \'fade\',
    html: true,
	placement: "right"
});
$(document).on("change", "#cantProdItem", function(){
	var cr = $("#cantRegalo").attr("data-cant");
	//alert("c:"+cr);
	if(parseInt($(this).val())>parseInt(cr)){
		$("#errorCantidad").html(\'<p class="alert alert-danger" role="alert">Cantidad solicitada no es igual a la definida en campaña</p>\');
	}
	else{
		var ntotal = parseInt(cr)-parseInt($(this).val());
		if(ntotal==0){
			$("#productosReg").prop("disabled", true);
			$("#btn_checkout").prop("disabled", false);
		}
		/*var sel = $("#productosReg");
		var id = sel.val();
		$("#productosReg").find("option:selected").prop("disabled", true);	
		$("#cantRegalo").attr("data-cant", ntotal);
		$("#cantRegalo").text(ntotal);
		var htmlTr = \'<tr>\';
		htmlTr += \'<td>\'+sel.find("option:selected").text()+\'</td>\';
		htmlTr += \'<td><input type="hidden" class="cantProds" id="\'+id+\'" name="cantProds[\'+id+\']" value="\'+$(this).val()+\'" size="2"/>\'+$(this).val()+\'</td>\';
		htmlTr += \'<td><span class="glyphicon glyphicon-trash deleteItem"></span></td>\';
		htmlTr += \'</tr>\';
		$("#listProductoRegalo").append(htmlTr);
		$("#errorCantidad").html("");
		$(this).val(1);
		$(\'#modalCantProd\').modal(\'hide\');*/
	}
});
$(document).on("click", "#btnAceptarCant", function(){
	var cr = $("#cantRegalo").attr("data-cant");
	if(parseInt($("#cantProdItem").val())>parseInt(cr)){
		$("#errorCantidad").html(\'<p class="alert alert-danger" role="alert">Cantidad solicitada no es igual a la definida en campaña</p>\');
	}
	else{
		var ntotal = parseInt(cr)-parseInt($("#cantProdItem").val());
		if(ntotal==0){
			$("#productosReg").prop("disabled", true);
			$("#btn_checkout").prop("disabled", false);
		}
			//$("#productosReg").prop("disabled", true);
		var sel = $("#productosReg");
		var id = sel.val();
		$("#productosReg").find("option:selected").prop("disabled", true);	
		$("#cantRegalo").attr("data-cant", ntotal);
		$("#cantRegalo").text(ntotal);
		var htmlTr = \'<tr>\';
		htmlTr += \'<td>\'+sel.find("option:selected").text()+\'</td>\';
		htmlTr += \'<td><input type="hidden" class="cantProds" id="\'+id+\'" name="cantProds[\'+id+\']" value="\'+$("#cantProdItem").val()+\'" size="2"/>\'+$("#cantProdItem").val()+\'</td>\';
		htmlTr += \'<td><span class="glyphicon glyphicon-trash deleteItem"></span></td>\';
		htmlTr += \'</tr>\';
		$("#listProductoRegalo").append(htmlTr);
		$("#errorCantidad").html("");
		$("#cantProdItem").val(1);
		$(\'#modalCantProd\').modal(\'hide\');
	}
});
$(document).on("change", "#productosReg", function(){
	var id = $(this).val();
	if(id!=""){
		$("#cantProdItem").attr("max", $("#cantRegalo").attr("data-cant"));
		$(\'#modalCantProd\').modal("show");
		/*$(this).find("option:selected").prop("disabled", true);
		var htmlTr = \'<tr>\';
		htmlTr += \'<td>\'+$(this).find("option:selected").text()+\'</td>\';
		htmlTr += \'<td><input type="hidden" class="cantProds" name="cantProds[\'+id+\']" value="1" size="2"/></td>\';
		htmlTr += \'<td><span class="glyphicon glyphicon-trash deleteItem"></span></td>\';
		htmlTr += \'</tr>\';
		$("#listProductoRegalo").append(htmlTr);*/
	}
});
$(document).on("click", ".deleteItem", function(){
	var v1 = $(this).parent().parent().find("input").val();
	var v2 = $("#cantRegalo").attr("data-cant");
	var tt = parseInt(v1)+parseInt(v2);
	//alert($(this).parent().parent().find("input").val());
	$("#cantRegalo").attr("data-cant", tt);
	$("#cantRegalo").text(tt);
	$("#productosReg").prop("disabled", false);
	var id = $(this).parent().parent().find("input").attr("id");
	//alert(id);
	$("#productosReg option[value=\'"+id+"\']").prop("disabled", false);
	$(this).parent().parent().remove();
});
	', yii\web\View::POS_READY, 'my-button-handler' );
// print ini_get('upload_max_filesize');
?>
<style>
.button-sp:active, .button-sp:hover {
	background-color: #000;
	color: #fdb913 !important;
	text-decoration: none !important;
}

.input-group-btn-vertical button {
	font-size: 10px;
	padding: 0px 5px;
	color: #333;
	background-color: #fff;
	border-color: #ccc;
	border: 1px solid #ccc;
	display: inline-block;
	position: absolute;
	height: 17px;
}

.input-group-btn-vertical button:first-child {
	margin-top: -16px;
	border-radius: 0px 4px 0px 0px;
}

.input-group-btn-vertical button:last-child {
	margin-top: 1px;
	margin-left: -0px;
	border-radius: 0px 0px 4px 0px;
}

.cant_prod {
	display: inline-block;
	width: 45px;
	padding: 2px 1px;
}

.button_addcart {
	padding: 3px 4px;
	/*      position: absolute;*/
}

@media screen and (max-width: 767px) {
	.name {
		font-size: 12px;
	}
}
.table.table-bordered tbody tr td{
	vertical-align: middle;
	padding: 5px 3px;
}
</style>
<h1><span class="glyphicon glyphicon-shopping-cart"></span> <?= Html::encode($this->title) ?></h1>
<div class="carrito">
	<?php
	$disabled = false;
    if(count($cartlist)>0){
    	/*print "<pre>";
    	print_r($promoData);
    	print_r($cartlist);
    	print "</pre>";*/
    	$json = json_encode($promoData);
    	$total = array_sum(array_column($cartlist, "subtotal"));
    	$cantTotal = array_sum(array_column($cartlist, "q"));
    	$descTotal = $total;
    	$firstKey = array_key_first($cartlist);
    	if(isset($cartlist[$firstKey]["dsc"])){
    		$descTotal = array_sum(array_column($cartlist, "dsc"));
    	}
    Pjax::begin(['id'=>'gridAjax']);    
    ?>
	<div class="row">
		<div class="table-responsive">
	        <table class="table table-bordered table-hover">
				<thead>
					<tr style="background: #f5f5f5;">
						<th colspan="2">Producto</th>
						<th>Precio(Uni)</th>
						<th>Cant.</th>
						<th>Subtotal</th>
						<?php //if(isset($cartlist[$firstKey]["dsc"])){ ?>
						<th>Descuento</th>
						<th>%</th>
						<?php //} ?>
						<th>Total</th>
						<th></th>
					</tr>
				</thead>
				<tbody>
	        <?php
			foreach ( $cartlist as $key => $cart ) {
				$prod = \backend\models\Producto::findOne ( $key );
				?>
	            <tr>
	            	<td><img style="width:75px" data-toggle="tooltip" data-html="true" title="<img src='<?= $cart['img'] ?>' width='250px'>" src="<?= $cart['img'] ?>" alt="<?= $cart['name'] ?>" /></td>
					<td>					
						<p class="name" style="display: inline-grid;">
							<b><?= $cart['code'] ?></b><br />
							<?= $cart['name'] ?>
						</p>
					</td>
					<td align="right"><?php
					$price = number_format($cart['price'], 2, ',', '.');
					print 'Bs.'.$price; ?></td>
					<td>
						<input type="number" class="cant_prod form-control"
							value="<?= $cart['q'] ?>" min="1" max="100" id="<?= $key ?>" />
							</td>
							
							<?php
							$b=0;
							$subt = 0;
							$subtotal = $cart["subtotal"];
							$s1 = 0;
							if(isset($cart["dsc"])){
								//print "*".$cart["dsc"];
								$s1 = $cart["subtotal"]-$cart["dsc"];
								$subt += $s1;
								$subtotal = $cart["dsc"];
								$a = $cart["subtotal"] - $cart["dsc"];
								$b = number_format(($a/$cart["subtotal"]*100), 0, ",", '.');
								//print 'Bs.<strike>'.$subtotal.'</strike></td><td align="right"><span class="subtotal"><b>Bs.'.$subt.' <br/>(-'.$b.'%)</b></span></td>';
							}
							//$subtotal = ;
							//$subtt = number_format($subtt, 2, ',', '.');
							?>
							<td align="right">
								Bs. <?= number_format($cart["subtotal"],2,",", ".") ?>
							</td>
							<td align="right"><span class="subtotal"><b><?= $s1>0?'Bs.'.number_format($s1, 2, ",", "."):'-' ?></b></span></td>
							<td align="right"><?= $s1>0?number_format($b, 2, ", ", ".").' %':'-' ?></td>
							<td align="right">Bs.<?= number_format($subtotal, 2, ',', '.') ?></td>
							<td><a class="del_cart" href="<?= Url::to(["/account/cart", "idpdel"=>$key]) ?>" title="Borrar del carrito"><i class="glyphicon glyphicon-trash"></i></a></td>
						</tr>					
					<?php }
					?>
					<tr>
						<td colspan="3" align="right"><b>Total</b></td>
						<td><?= $cantTotal ?></td>
						<td align="right">Bs.<?= number_format($total, 2, ',', '.') ?></td>
						<td align="right"><?= $subt>0?'Bs.'.number_format($subt, 2, ",", "."):'-' ?></td>
						<td></td>
						<?php 
						/*if($descTotal>0){
							$total = number_format($total, 2, ',', '.');
							$descTotal = number_format($descTotal, 2, ',', '.');
							print 'Bs.<strike>'.$total.'</strike></td><td align="right"><span class="subtotal"><b>Bs.'.$descTotal.'</b></span></td>';
						}
						else
							print '<span class="subtotal">Bs.'.$total.'</span>';*/
						?>
						<td><b>Bs.<?= number_format($descTotal, 2, ',', '.') ?></b></td>
					</tr>
				</tbody>
	        </table>
        	<?php
        	$htmlResponse = '';
        	//$a = true;
        	/*print '<pre>';
        	print_r($promoData);
        	print '</pre>';*/
        	foreach ($promoData as $promo) {
        		if(isset($promo['content'])){
        			if($promo['type']==1){
        				$htmlResponse .= '<h4 style="margin-top: 0;">'.$promo["message"].'</h4>';
	        			//$promoData['content'];
	        			//$ttotal = number_format($promoData['content'], 2, ',', '.');
	        			//$htmlResponse .= '<p><b>Bs.<strike>'.$total.'</strike> (Bs.0)</b></p>';
	        		}
	        		if($promo['type']==3){
	        			$promoApp = $promo['content'];
	        			$htmlResponse .= '<h4 style="margin-top: 0;">'.$promo["message"].'</h4>';
	        			$htmlResponse .= '<p>'.$promoApp['name'].'</p>';
	        			$htmlResponse .= '<p><img src="'.$promoApp['banner'].'" width="200"/></p>';
	        		}
	        		if($promo['type']==4){
	        			$disabled = true;
	        			$promoApp = $promo['content'];
	        			$htmlResponse .= '<h4 style="margin-top: 0;">'.$promo["message"].'</h4>';
	        			//$htmlResponse .='<label>Seleccione productos de su preferencia</label>';
	        			$htmlResponse .= '<div>'.Html::dropDownList('productos', '', $promoApp['listProductos'], ['disabled'=>is_string($validate)?true:false, 'id'=>'productosReg', 'prompt'=>'Seleccione productos de su preferencia', 'class'=>'form-control', 'style'=>'display: inline-block;width: 50%;']).' <label>Cantidad Disponible:</label> <span id="cantRegalo" data-cant="'.$promoApp['cant'].'">'.$promoApp['cant'].'</span></div>';
	        			//$htmlResponse .= '<input type="" id="" required>';
	        			$htmlResponse .= '<table class="table" id="listProductoRegalo">
								<tr>
									<th>Nombre Producto</th>
									<th>Cantidad</th>
									<th></th>
								</tr>
								</table>';
	        		}
	        	}
        	}
        	?>
		</div>
	</div>
	<div class="row text-center">
	<?php $form = ActiveForm::begin([
    	'id' => 'promocion-form',
		'action' => ['/account/checkout']
    ]); ?>
		<input id="promoData" type="hidden" name="promoData" value="<?php echo $json ?>"/>
		<textarea id="promoData" name="promoData" rows="5" cols="80" style="display: none"><?php echo $json ?></textarea>
		<?php if($htmlResponse){ ?>
		<div id="contentPromoDiv" class="alert alert-info"><?= $htmlResponse ?></div>
		<?php } ?>
		<div class="col-md-5">
			<?php //Html::button('Actualizar carrito', ['class'=>'button button-sp', 'id'=>'btn_updateCart', 'disabled'=>true])
    		//$validate = "Su credito esta en mora";
    		$disabled = false;
    		if(is_string($validate)){
    			$disabled = true; ?>
    		<div class="alert alert-danger" role="alert">
    			<b><?= $validate ?></b><br/>
    			Revise facturas pendientes <?= Html::a('Aquí', ['/account/saldodeudor']) ?>
    		</div>
    		<?php }
    		if($pend){
    			print "<div class=\"alert alert-warning text-left\">Tiene un pedido de pago en proceso, para finalizar el pago haga click ".Html::a("aquí", ["pagarpedido", "id"=>$pend])."</div>";
    			//$dist = 'disabled';
    			$disabled = true;
    		}
    		?>
		</div>
		<div class="col-md-7" align="right">
			<?php
			//echo is_string($validate)? '<label><input type="checkbox" id="aceptSend" name="aceptSend" value="1"/> Enviar a pedidos provisionales</label>' : '';
			//Html::a('Proceder con la compra de productos', ['/account/checkout'], ['class'=>'button button-sp']);
			?>
			<?= Html::a('Vaciar', ['/account/cart', 'delcart'=>'1'], [ 'class'=>'button button-sp', 'style'=>'background-color:#ccc !important; color:#000 !important;'])?>
			<?= Html::a('Seguir comprando', ['/site/page', 'url'=>'productos'], [ 'class'=>'button button-sp', 'style'=>'background-color:#ccc !important; color:#000 !important;'])?>
			<?= Html::submitButton(is_string($validate)?'Continuar':'Comprar ahora', [ 'id'=>'btn_checkout', 'class'=>'button button-sp', 'disabled'=>$disabled])?>
		</div>
		<!--<div class="col-md-6">
		<?= Html::a('Comprar a Cr&eacute;dito', ['/account/cartlist'], ['class'=>'button button-sp'])?>
		</div>-->
		<?php ActiveForm::end(); ?>
	
	</div>
	<?php
		Pjax::end();
      	}
        else{ ?>
        <p class="text-center">Aún no ha agregado productos al carrito</p>
        <p class="text-center">
        	 <?= Html::a('Ir al catálogo', ['/site/page', 'url'=>'productos'], ['class'=>'button button-sp'])?>
        </p>
        <?php } ?>
        
	<div class="row"><br/>
		<div class="panel panel-info">
		  	<div class="panel-heading"><b>Para cualquier consulta comunícate con nosotros</b></div>
		  	<div class="panel-body">
		  		<label>Teléfono:</label>
		    	<p><?= $un["phone"] ?></p>
		    	<label>Dirección:</label>
		    	<p><?= $un["address"] ?></p>
		  	</div>
		</div>
	</div>
</div>
<div class="modal fade bs-example-modal-sm" tabindex="-1" role="dialog" id="modalCantProd">
    <div class="modal-dialog modal-sm" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                <h4 class="modal-title">Cantidad</h4>
            </div>
            <div class="modal-body">
                <input type="number" class="form-control" id="cantProdItem" name="cantProds1" value="1" min="1" />
                <div id="errorCantidad" style="padding-top: 15px"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" id="btnAceptarCant">Aceptar</button>
            </div>
        </div>
    </div>
</div>