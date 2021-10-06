<?php 
/* @var $model backend\models\Pedido */
/* @var $cart backend\models\Carro */
$date = new \DateTime($model->fecha_pedido);
$promoApp = json_decode($model->detallepromocion, true);
if(!is_array($promoApp))
	$promoApp = [];
?>
<h3><?= 'Pedido realizado Nro. '.$model->codigo_transac ?></h3>
<table border="1">
	<tr>
		<th><b>Codigo SAI: </b></th>
		<td><?= $model->codigo_transac?$model->codigo_transac:'-' ?></td>
	</tr>
	<tr>
		<th><b>Observacion: </b></th>
		<td>Pedido procesado <?= $model->codigo_transac?'':', <b>pendiente en SAI</b>' ?></td>
	</tr>
	<tr>
		<th><b>Contado: </b></th>
		<td>SI</td>
	</tr>
	<tr>
		<th><b>CÃ³digo Pago: </b></th>
		<td><?= $codePay ?></td>
	</tr>
	<tr>
		<th><b>CÃ³digo: </b></th>
		<td><?= $model->user->otros ?></td>
	</tr>
	<tr>
		<th><b>Cliente: </b></th>
		<td><?= $model->razon_social ?></td>
	</tr>
	<tr>
		<th><b>NIT: </b></th>
		<td><?= $model->nit_ci ?></td>
	</tr>
	<tr>
		<th><b>Fecha: </b></th>
		<td><?= $date->format('d/m/Y H:i:s') ?></td>
	</tr>
	<tr>
		<th><b>Direcci¨®n: </b></th>
		<td><?= $model->direccion ?></td>
	</tr>	
</table>
<br/>
<table border="1">
	<tr>
		<th><b>Codigo</b></th>
		<th><b>Producto</b></th>
		<th><b>Precio</b></th>
		<th><b>Cantidad</b></th>
		<th><b>SubTotal</b></th>
		<th><b>Descuento</b></th>		
		<th><b>SubTotal(-Dscto)</b></th>
	</tr>
	<?php
	$subtotal = 0;
	$subtotaldsc = 0;
	$total = 0;
	foreach ($cartList as $key=>$cart) {
		$subtotal += $cart["subtotal"];
		$subtotaldsc += ($cart["subtotal"]-$cart["dsc"]);
		$total += $cart["dsc"];
		//$des = is_numeric($cart["dsc"]);
	?>	
	<tr>
		<td><?= $cart["code"] ?></td>
		<td><?= $cart["name"] ?></td>
		<td><?= number_format($cart["price"], 2, ',', '.') ?></td>
		<td><?= $cart["q"] ?></td>
		<td><?= number_format($cart["subtotal"], 1, ',', '.') ?></td>
		<td><?= number_format(($cart["subtotal"]-$cart["dsc"]), 2, ',', '.') ?></td>
		<td><?= $cart["dsc"] ?></td>
	</tr>
	<?php } ?>
	<tr>
		<td colspan="4"><b>MONTO TOTAL PAGADO</b></td>
		<td>Bs.<?= number_format($subtotal, 2, ",", ".") ?></td>
		<td>Bs.<?= number_format($subtotaldsc, 2, ",", ".") ?></td>
		<td>Bs.<?= number_format($total, 2, ",", ".") ?></td>
	</tr>
</table>
<?php
	$htmlResponse = '';
	foreach ($promoApp as $key=>$promo) {
		if($promo['type']==1){
			$htmlResponse .= '<h4>'.$promo["message"].'</h4>';
			//$htmlResponse .= '<p><b><strike>'.$total.'</strike> ('.$promo['content'].')</b></p>';
		}
		if($promo['type']==3){
			$promoData = $promo['content'];
			/*$htmlResponse = '<h3>Por cumplir las condicones de la prmocion te regalamos</h3>';
			$htmlResponse .= '<p>'.$promoData['name'].'</p>';
			$htmlResponse .= '<p><img src="'.$promoData['banner'].'" width="200"/></p>';*/
			
			$htmlResponse .= '<h4>'.$promo["message"].' <b>CÃ³digo: </b>'.$promoData["code"].'</h4>';
			$htmlResponse .= '<p>'.$promoData['name'].'</p>';
			$htmlResponse .= '<p><img src="'.$promoData['banner'].'" width="200"/></p>';
		}
		if($promo['type']==4){
			$promoData = $promo['content'];
			$htmlResponse = '<h3>Productos de Regalo</h3>';
			//$htmlResponse .='<label>Seleccione productos de su preferencia</label>';
			$htmlResponse .= '<table class="table" id="listProductoRegalo" width="100%">
						<tr>
							<th>Nombre Producto</th>
							<th>Cantidad</th>
						</tr>';
			foreach ($promoData['listProductos'] as $idp => $cant) {
				$prod1 = \backend\models\Producto::findOne($idp);
				$htmlResponse .= '<tr>
							<td>'.$prod1->nombre.'</td>
							<td>'.$cant.'</td>
						</tr>';
			}
			$htmlResponse .= '</table>';
		}
	}
	$htmlResponse = '<div class="alert alert-info">'.$htmlResponse.'</div>';
	?>
	<div class="">
		<?= $htmlResponse ?>
    </div>