<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model backend\models\Cobros */

$this->title = 'Detalle cobro';
$this->params['breadcrumbs'][] = ['label' => 'Cobros', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="cobros-view">

    <h1><?= Html::encode($this->title) ?></h1>


    <?= DetailView::widget([
    'model' => $model,
    'attributes' => [
    	//'codigoTransac',
    	[
    		'attribute'=>'codigoTransac',
    		'value'=>function($model){
	    		$pago = $model->getStatusPay();
	    		if($pago!==null && $pago->estado==1 && $model->codigoTransac==""){
	    			return Html::a('Enviar cobro al SAI', ['aprobar', 'id'=>$model->id], ['class'=>'btn btn-primary']);
	    		}
	    		return $model->codigoTransac;
    		},
    		'format'=>'raw'
    	],
    	'fechaPago',
    	[
    		'attribute'=>'montoPago',
    		'value'=>function($model) {
    			$tt = $model->getTotal();
    			return '<b>Bs.</b><span> '.number_format($tt, 2, ',', '.').'</span>';
    		},
    		'format'=>'raw'
    	],
    	[
    		'label'=>'Nro. Ctas.',
    		'value'=>function($model) {
    			return $model->getNroCtas();
    		}
    	],
    	[
    		'attribute'=>'user_id',
    		'value'=>function($model){
    			return $model->client->otros;
    		}
    	],
    	[
    		'attribute'=>'user_id',
    		'value'=>function($model){
    			return $model->client->persona->first_name;
    		}
    	],
    	[
    		'attribute'=>'estado',
    		'value'=> function($model) {
    			//return $model->getStatus($model->estado);
    			$pago = $model->getStatusPay();
    			if($pago){
    				$imgSrc = $pago->metodoPago==1?"pay_qrcode.png":"pay_khipu.png";
    				$code = $pago->codigoPago;
    				if($pago->estado==1){
    					return "Pagado".", Código: ".$code." Método: ".Html::img(Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgSrc, ["style"=>"width: 40px;"]);
    				}
    				elseif ($pago->estado==0){
    					//$pay = new \backend\models\Pago;
    					//$pago->getStatus();
    					return " Pendiente".", Código: ".$code." Método: ".Html::img(Yii::$app->urlManagerFrontend->baseUrl."/media/".$imgSrc, ["style"=>"width: 40px;"]);
    				}
    					
    			}
    			else{
    				return "Pendiente";
    			}
    		},
    		'format'=>'raw'
    	],
    ],
    ]) ?>
    <table class="table table-bordered table-hover">
			<thead>
				<tr style="background: #f5f5f5;">
					<th>Cuenta</th>
					<th>Factura</th>
					<th>Importe Total</th>
					<th>SubTotal</th>
					<th>Saldo</th>
				</tr>
			</thead>
			<tbody>
        <?php
        $total = 0;
        $desc = 0;
        $descTotal = 0;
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
            	<td><?= $cart->nroCxC ?></td>
            	<td><?= $cart->nroFac ?></td>
            	<td style="text-align: right;"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($cart->importeTotal, 2, ",", ".") ?></td>
            	<td style="text-align: right;"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($cart->monto, 2, ",", ".") ?></td>
				<td style="text-align: right;"><?= '<span style="float:left;">'.$tpMon.'</span>'.number_format($saldo, 2, ",", ".") ?></td>				
			</tr>					
				<?php }
				?>
				<tr>
					<td colspan="3" align="right"><b>Total Pagado</b></td>
					<td style="text-align: right;">
					<?php 
						if($desc>0){
							print '<strike>'.$total.'</strike> <span class="subtotal"><b>'.$descTotal.'</b></span>';
						}
						else
							print '<span class="subtotal">'.'<span style="float:left;">'.$tpMon.'</span>'.number_format($total, 2, ',', '.').'</span>';
						?>
					</td>
					<td style="text-align: right;"></td>
				</tr>
			</tbody>
        </table>

</div>
