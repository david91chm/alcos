<?php 
/* @var $model backend\models\Pedido */
/* @var $cart backend\models\Carro */
$date = new \DateTime($model->fechaPago);
?>
<h3><?= 'Cobranza Realizada Nro. '.$model->codigoTransac ?></h3>
<table border="1">
	<tr>
		<th><b>Código SAI: </b></th>
		<td><?= $model->codigoTransac?$model->codigoTransac:'-' ?></td>
	</tr>
	<tr>
		<th><b>Observación: </b></th>
		<td>Cobro procesado<?= $model->codigoTransac?'':', <b>pendiente en SAI</p>' ?></td>
	</tr>
	<tr>
		<th><b>Código Pago: </b></th>
		<td><?= $codePay ?></td>
	</tr>
	<tr>
		<th><b>Código: </b></th>
		<td><?= $model->user->otros ?></td>
	</tr>
	<tr>
		<th><b>Cliente: </b></th>
		<td><?= $model->user->persona->razon_social ?></td>
	</tr>
	<tr>
		<th><b>Fecha: </b></th>
		<td><?= $date->format('d/m/Y H:i:s') ?></td>
	</tr>	
</table>
<br/>
<table border="1">
	<tr>
		<th><b>Cuenta</b></th>
		<th><b>Factura</b></th>
		<th><b>Importe Total</b></th>
		<th><b>Monto Pagado</b></th>
		<th><b>Saldo</b></th>
	</tr>
	<?php
	$total = 0;
	foreach ($payItem as $key=>$cart) {
	$total += $cart["monto"];
	?>	
	<tr>
		<td><?= $cart["nroCxC"] ?></td>
		<td><?= $cart["nroFac"] ?></td>
		<td><?= $cart["importeTotal"] ?></td>
		<td><?= $cart["monto"] ?></td>
		<td><?= ($cart["saldoImporte"]-$cart["monto"]) ?></td>
	</tr>
	<?php } ?>
	<tr>
		<td colspan="3"><b>MONTO TOTAL PAGADO</b></td>
		<td><?= $total ?></td>
		<td></td>
	</tr>
</table>