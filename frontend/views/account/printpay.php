<?php
/*
 @var $model \backend\models\Cobros
 */
?>
<style>
h3, p{
	text-align: center;
}
h3{
	margin-bottom: 0px;
}
p{
	margin-top: 0px;
}
table.table1{
	width: 100%;
}
table.table1 tr td, table.table1 tr th {
	border:0px solid #ccc;
	text-align: center;
}
table.detail-view tr th {
	text-align: left;
	width: 180px;
}
</style>
<div style="padding-top: 40px;"></div>
<h3>RECIBO DE COBRANZA</h3>
<p>"NO VÁLIDO PARA CRÉDITO FISCAL IVA"</p>
<?= yii\widgets\DetailView::widget([
    'model' => $model,
	/*'options'=>[
		'class'=>'detailView'
	],*/
    'attributes' => [
            //'id',
           	//'pedido_id',
            //'codigo',
    		[
    			'attribute'=>'id',
    			/*'value'=>function($model) {
    				;
    			},*/
    			'label'=>'Recibo N°:',
			],
    		[
	    		'attribute'=>'estado',
    			'label'=>'Código pago:',
	    		'value'=> function($model) {
		    		//return $model->getStatus($model->estado);
			    	$pago = $model->getStatusPay();
			    	if($pago){
			    		return $pago->codigoPago;    		
			    	}
			    	else{
			    		return "-";
			    	}
	    		},
    		],
            [
            	'attribute'=>'fechaPago',
            	'value'=>function($model) {
            		$f = new \DateTime($model->fechaPago);
            		return $f->format("d/m/Y")."&nbsp;&nbsp;&nbsp;&nbsp;<b>Hora:</b> ".$f->format("H:i");
            	},
            	'label'=>'Fecha de Pago:',
            	'format'=>'html'
            ],
            [
            	'label'=>'Nombre de Cliente:',
            	'value'=> function($model){
            		return $model->user->persona->razon_social;
            	}
            ],
            //'para_fecha',
            //'fecha_entrega',
			[
				'attribute'=>'estado',
				'label'=>'Código Cliente:',
				'value'=> function($model) {
					return $model->user->otros;
				}
			],
			[
				'attribute'=>'codigoTransac',
				/*'value'=>function($model){
					if ($model->estado==0) {
						//'Código de Transacción';
					}
					elseif ($model->estado == 1){
						return $model->codigo_transac." ".Html::a('Pagar pedido', ['payup', 'id'=>$model->id], ['class'=>'button button-sp']);
					}
					return $model->estado;
				},*/
				'format'=>'raw'
			],
            //'direccion2',
            //'orden',
            //'medio',
    ],
    ]);
	?>
	<br/>
	<hr>
<table class="table1">
			<thead>
				<tr style="background: #f5f5f5;">
					<th>Factura</th>
					<th>Nro. Cta.</th>
					<th>Importe Total</th>
					<th>SubTotal</th>
					<th>Saldo</th>
				</tr>
			</thead>
			<tbody>
        <?php
        $total = 0;
        $descTotal = 0;
        //print_r($cartList);
        $desc = 0;
        $tpMon = 'Bs.';
        $saldoTotal = 0;
		foreach ( $cartlist as $key => $cart ) {
			// $precio = $prod->getPrecio($prod->id);
			$subtotal = $cart->monto;
			$total += $subtotal;
			$descTotal += $subtotal-($subtotal*$desc);
			$saldo = $cart->saldoImporte - $cart->monto;
			$saldoTotal += $saldo;
			?>
            <tr>
            	<td><?= $cart->nroFac ?></td>
            	<td><?= $cart->nroCxC ?></td>
            	<td><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($cart->importeTotal, 2, ",", ".") ?></td>
            	<td><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($cart->monto, 2, ",", ".") ?></td>
				<td><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($saldo, 2, ",", ".") ?></td>				
			</tr>					
				<?php }
				?>
				<tr>
					<td colspan="3"><b>Total Pagado</b></td>
					<td>
					<?php 
						if($desc>0){
							print '<strike>'.number_format($total, 2, ',', '.').'</strike> <span class="subtotal"><b>'.number_format($descTotal, 2, ',', '.').'</b></span>';
						}
						else
							print '<span class="subtotal">'.'<span style="">'.$tpMon.'</span>'.number_format($total, 2, ',', '.').'</span>';
						?>
					</td>
					<td><!--span class="subtotal"><span style=""><?= $tpMon ?></span><?= number_format($saldoTotal, 2, ",", ".") ?></span--></td>
				</tr>
			</tbody>
        </table>