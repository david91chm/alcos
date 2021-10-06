<?php

namespace backend\models;

use Yii;

/**
 * This is the model class for table "alcos_pagos".
 *
 * @property int $id
 * @property int $razonPago 1:Pedidos, 2:Cobros
 * @property int $razonPago_id
 * @property string $codigoPago
 * @property int $estado
 * @property int $metodoPago 1: Codigo QR mc4, 2: Khipu
 * @property string $atributosPago
 * @property float $monto
 * @property string $moneda
 * @property string $glosa
 * @property int $receiverId
 * @property string $secretKey
 */
class Pago extends \yii\db\ActiveRecord
{
	/**
	 * {@inheritdoc}
	 */
	public $message;
	public $receiverId = 173726; //Khipu test
	public $secretKey = '27e2dbec9b5f83a0fd557ab8c447f17f5ffb12a3'; //khipu test
	//public $receiverId = 268391; //Khipu
	//public $secretKey = '0c04541121d808c386f69f6d967130904f742421'; //khipu
	public static function tableName()
	{
		return 'alcos_pagos';
	}
	
	/**
	 * {@inheritdoc}
	 */
	public function rules()
	{
		return [
			[['razonPago', 'codigoPago', 'estado', 'metodoPago', 'atributosPago', 'monto', 'moneda', 'glosa'], 'required'],
			[['razonPago', 'razonPago_id', 'estado', 'metodoPago'], 'integer'],
			[['atributosPago', 'moneda', 'glosa'], 'string'],
			[['monto'], 'number'],
			[['codigoPago'], 'string', 'max' => 30],
		];
	}
	
	/**
	 * {@inheritdoc}
	 */
	public function attributeLabels()
	{
		return [
			'id' => 'ID',
			'razonPago' => 'Razon Pago', //1:pedido, 2:cobros
			'razonPago_id' => 'Id Pago', //1:pedido, 2:cobros
			'codigoPago' => 'Codigo Pago',
			'estado' => 'Estado', //1:Confirmado, 0:Pendiente
			'metodoPago' => 'Metodo Pago',
			'atributosPago' => 'Atributos Pago', //Atributos de pago :json
			'monto',
			'moneda',
			'glosa'
		];
	}
	public static function getPagoInfo($pdId, $rzn) {
		return self::findOne(["razonPago_id"=>$pdId, "razonPago"=>$rzn]);
	}
	public function getIdPay($metodoPago, $count = null) {
		$length = 8;
		if(!$count){
			$sql = "SELECT codigoPago FROM alcos_pagos WHERE metodoPago=".$metodoPago." ORDER BY codigoPago DESC LIMIT 1";
			$idPay = Yii::$app->db->createCommand($sql)->queryScalar();
			if(!$idPay)
				$idPay = 50;
				else {
					$idPay += 1;
				}
		}
		else {
			$idPay = $count+1;
		}
		
		$a = (string) $idPay;
		$cnum = strlen($a);
		$cero1 = $length-$cnum;
		$ceros = array_fill(0, $cero1, "0");
		$idStr = (string) $idPay;
		$ceroStr = implode("", $ceros);
		//print $length." - ".$cnum." = ".$cero1." -> ".$ceroStr.$idStr." ";
		$idPay = $ceroStr.$idStr;
		
		return $idPay;
	}
	
	public function pagoSip($razonPago, $id, $monto, $glosa, $moneda="BOB"){
		//$pago = $pg; $this
		$fechaVnto = date("d/m/Y");
		$this->monto = $monto;
		$this->moneda = $moneda;
		$this->glosa = $glosa;
		$this->estado = 0;
		$this->razonPago = $razonPago;
		$this->metodoPago = 1;
		$this->razonPago_id = $id;
		
		//$idPay = $this->getIdPay(1);
		$idPay = uniqid('qr');
		$idPay = strtoupper($idPay);
		//print $idPay; exit();
		$ar = new \backend\models\PagoSip();
		$ar->generarToken();
		//$token = $data["objeto"]["token"];
		//print $token; exit();
		//$cm = true;
		//while ($cm) {
			$this->codigoPago = $idPay;
			$data = $ar->generarQr($this->codigoPago, $glosa, $this->monto, $fechaVnto, $this->moneda);
			//print_r($data); exit();
			if(isset($data["objeto"]["imagenQr"])){
				//$cm = false;
				$imageQR = $data["objeto"]["imagenQr"];
				unset($data["objeto"]["imagenQr"]);
				$this->atributosPago = json_encode($data["objeto"]);
				$this->save();
				$fileName = ($this->razonPago==1?"ped":"pay")."_".$this->id.".jpg";
				$qrImg = Yii::getAlias("@frontend")."/web/media/pagosQR/".$fileName;
				//file_put_contents($qrImg, base64_decode($imageQR));
				
				$imageData = base64_decode($imageQR);
				$source = imagecreatefromstring($imageData);
				$imageName = $qrImg;
				$imageSave = imagejpeg($source,$imageName);
				imagedestroy($source);
				
				$data = ['code'=>$data["codigo"], 'desc'=>'<p>Ingrese a su aplicacion de pago y escanee el codigo QR, una vez cancelado presione el boton "Verificar Pago"</p> <img src="'.\Yii::$app->urlManagerFrontend->createAbsoluteUrl([""])."media/pagosQR/".$fileName.'" alt="No image"/>', 'estado'=>0];
				//return '<img src="data:image/png;base64, '.$imageQR.'"  />';
				//return '{"img":"<img src=\"'..'\" alt=\"'.$glosa.'\" />"}';
				return $data;
			}
			else if(isset($data["code"]) && $data["code"]==0){
				//$cm = false;
				return ["msg"=>"Ocurrió un error en el servidor"];
			}
			else if(isset($data["codigo"]) && $data["codigo"]==9999){
				return ["msg"=>$data["mensaje"], 'code'=>$data["codigo"]];
			}
			return ["msg"=>"Ocurrió un error en el servidor de pagos SIP"];
			//$idPay = $this->getIdPay(1, $idPay);
			/*$cm = FALSE;
			 print $idPay;
			 exit();*/
		//}
	}
	
	public function pagoKhipu($razonPago, $id, $monto, $glosa, $user, $moneda="BOB") {
		//print_r($user->email); exit();
		$this->monto = $monto;
		$this->moneda = $moneda;
		$this->glosa = $glosa;
		$this->estado = 0;
		$this->razonPago = $razonPago;
		$this->metodoPago = 2;
		$this->razonPago_id = $id;
		
		//print_r($pago->getErrors());
		//$idPay = $this->getIdPay(2); //1:codigo QR, 2:Khipu, 3:otros
		$idPay = uniqid('kp_');
		$receiverId = $this->receiverId;
		$secretKey = $this->secretKey;
		$config = new \Khipu\Configuration();
		$config->setReceiverId($receiverId);
		$config->setSecret($secretKey);
		$client = new \Khipu\ApiClient($config);
		$payments = new \Khipu\Client\PaymentsApi($client);
		//print $idPay; exit();
		
		$cm = true;
		$cc = 0;
		while ($cm || $cc<3) {
			$this->codigoPago = $idPay;
			//print $url;
			try {
				$cc +=1;
				$url = Yii::$app->urlApi->createAbsoluteUrl (["/confirmar/khipu", 'id'=>$this->codigoPago]);
				if($this->razonPago==1){
					$retUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl (["/account/pagarpedido", 'id'=>$id, 'msg'=>'1']);
					$canUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl (["/account/pagarpedido", 'id'=>$id]);
				}
				else {
					$retUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl (["/account/pagar", 'id'=>$id, 'msg'=>'1']);
					$canUrl = Yii::$app->urlManagerFrontend->createAbsoluteUrl (["/account/pagar", 'id'=>$id]);
				}
				$expires_date = new \DateTime();
				$expires_date->modify('+1 day');
				$opts = array(
					//"transaction_id" => "MTI-101",
					"transaction_id" => $this->codigoPago,
					"return_url" => $retUrl, // el usuario debe ser configurada por cada pago en el campo //En esta página el comercio debe decir que el pago está en proceso de verificación y que se debe esperar un momento
					"cancel_url" => $canUrl,
					"picture_url" => Yii::$app->urlManagerFrontend->createAbsoluteUrl (["/"])."media/pay.png",
					"notify_url" => $url, //notificación distinta para cada usuario
					"payer_name" => $user->first_name,
					"payer_email" => $user->email,
					"send_email" => true,
					"notify_api_version" => "1.3",
					"expires_date"=>$expires_date
				);
				//Visa 4042822634136195 fvnto 12/2024 cvv 204
				$response = $payments->paymentsPost(
					$glosa, //Motivo de la compra
					$this->moneda, //Monedas disponibles CLP, USD, ARS, BOB
					$this->monto, //Monto. Puede contener ","
					$opts //campos opcionales
					);
				$data = [
					'payment_id'=>$response->offsetGet("payment_id"),
					'payment_url'=>$response->offsetGet("payment_url"),
					'simplified_transfer_url'=>$response->offsetGet("simplified_transfer_url"),
					'transfer_url'=>$response->offsetGet("transfer_url"),
					'app_url'=>$response->offsetGet("app_url"),
					'ready_for_terminal'=>$response->offsetGet("ready_for_terminal"),
				];
				$cm = false;
				$json = json_encode($data);
				$this->atributosPago = $json;
				$this->save();
				//print_r($opts);
				//print $pago->codigoPago;
				return $data;
			} catch (\Khipu\ApiException $e) {
				echo print_r($e->getResponseBody(), TRUE); exit();
			}
			
			//$idPay = $this->getIdPay(2, $idPay);
		}
	}
	
	public function pagoSipVerify(Pago $pago) {
		$resp = ["desc"=>"Ocurrió un error interno"];
		$ps = new \backend\models\PagoSip();
		$data = $ps->estadoTransaccion($pago->codigoPago);
		if($pago->razonPago==1){
			$urlDir = \yii\helpers\Url::to(["/account/detallepedido", "id"=>$pago->razonPago_id]);
			$pref = "ped_";
			$resp["dirUrl"] = $urlDir;
		}
		else if($pago->razonPago==2){
			$urlDir = \yii\helpers\Url::to(["/account/detallepago", "id"=>$pago->razonPago_id]);
			$pref = "pay_";
			$resp["dirUrl"] = $urlDir;
		}
		if(isset($data["objeto"]["estadoActual"])){
			if($data["objeto"]["estadoActual"] == "PAGADO"){
				$qrImg = Yii::$app->request->baseUrl."/media/qrPagado.png";
				$resp["estado"] = 1;
				$resp["desc"] = "<img src=\"'.$qrImg.'\" alt=\"'.$pago->glosa.'\" />";
				//$data = ["dirUrl"=>$urlDir, "desc"=>"<img src=\"'.$qrImg.'\" alt=\"'.$pago->glosa.'\" />"];
				//return $resp;
			}
			else if($data["objeto"]["estadoActual"] == "PENDIENTE"){
				$qrImg = Yii::$app->urlManagerFrontend->createAbsoluteUrl([""]) .'media/pagosQR/'.$pref.$pago->id.".jpg";
				/*$resp = [
					"dirUrl"=>$urlDir,
					"desc"=>'<img src="'.$qrImg.'" alt="'.$pago->glosa.'" />'				
				];
				return $resp;*/
				$resp["estado"] = 0;
				$resp["desc"] = '<img src="'.$qrImg.'" alt="'.$pago->glosa.'" />';
			}
			else if($data["objeto"]["estadoActual"] == "INHABILITADO"){
				$resp["estado"] = 2;
				$resp["desc"] = 'Pago inhabilitado';
			}
			else if($data["objeto"]["estadoActual"] == "EXPIRADO"){
				$resp["estado"] = 3;
				$resp["desc"] = 'El pago ha expirado';
			}
			else{
				$resp["estado"] = 4;
				$resp["desc"] = 'No se ha podido completar el proceso';
			}
			/**/
		}
		//$qrImg = Yii::$app->request->baseUrl.'/media/qrPagado.png';
		return $resp;
		//return '<img src="'.$qrImg.'" alt="" />';
		//return $data;
	}
	
	public function pagoKhipuVerify($razonPago, $id, $dataInfo) {
		$receiverId = $this->receiverId; //Khipu prueba david91
		$secretKey = $this->secretKey; //khipu prueba david91
		
		$configuration = new \Khipu\Configuration();
		$configuration->setReceiverId($receiverId);
		$configuration->setSecret($secretKey);
		// $configuration->setDebug(true);
		
		$client = new \Khipu\ApiClient($configuration);
		$payments = new \Khipu\Client\PaymentsApi($client);
		try {
			$response = $payments->paymentsIdGet($dataInfo["payment_id"]);
			$resp = [
				'payment_id'=>$response->offsetGet("payment_id"),
				'payment_url'=>$response->offsetGet("payment_url"),
				//'simplified_transfer_url'=>$response->offsetGet("simplified_transfer_url"),
				//'transfer_url'=>$response->offsetGet("transfer_url"),
				'app_url'=>$response->offsetGet("app_url"),
				//'ready_for_terminal'=>$response->offsetGet("ready_for_terminal"),
				//'notification_token'=>$response->offsetGet("notification_token"),
				'expires_date'=>$response->offsetGet("expires_date")->format("Y-m-d H:i:s"),
				'status'=>$response->offsetGet("status"),
				'payer_name'=>$response->offsetGet("payer_name"),
				'payer_email'=>$response->offsetGet("payer_email"),
				'transaction_id'=>$response->offsetGet("transaction_id"),
			];
			
			if($resp["status"] == "pending"){
				$resp["estado"]=0;
				$resp["desc"]="Pendiente";
				$resp["dirUrl"] = \yii\helpers\Url::to(["/account/pagar", "id"=>$id]);
				return $resp;
			}
			else if($resp["status"] == "done"){
				//$pago->estado = 1;
				//$pago->save();
				//print "-------------"; exit();
				$text = '<h3><span class="glyphicon glyphicon-ok" style="color:#32ae51"></span> Pagado</h3><p>con: <img src="'.Yii::$app->request->baseUrl.'/media/pay_khipu_logo.png" width="70" alt="" /></p>';
				$resp['desc']=$text;
				if($razonPago==1){
					$resp["dirUrl"] = \yii\helpers\Url::to(["/account/detallepedido", "id"=>$id]);
					//$a = ["dirUrl"=>, "desc"=>$text];
				}
				else if ($razonPago==2) {
					$resp["dirUrl"] = \yii\helpers\Url::to(["/account/detallepago", "id"=>$id]);
					//$a = ["dirUrl"=>\yii\helpers\Url::to(["/account/pagar", "id"=>$id]), "desc"=>$text];
				}
				$resp["estado"]=1;
				//$data["desc"]="Pendiente";
				return $resp;
					//return $this->redirect(["/account/detallepedido", "id"=>$model->id]);
			}
			//print $response->offsetGet("status");
			//print_r($data);
			
		} catch (\Khipu\ApiException $e) {
			return print_r($e->getResponseBody(), TRUE); exit();
		}
	}
	
	public function getStatus() {
		//print $this->codigoPago." ***";
		$data = [];
		if($this->metodoPago==1){
			$ps = new \backend\models\PagoSip();
			$data = $ps->estadoTransaccion($this->codigoPago);
			if(isset($data["objeto"]["estadoActual"])){
				if($data["objeto"]["estadoActual"] == "PAGADO"){
					$this->estado = 1;
					$this->message = "Pagado";
				}
				else if($data["objeto"]["estadoActual"] == "PENDIENTE"){
					$this->estado = 0;
					$this->message = "Pendiente";
				}
				else if($data["objeto"]["estadoActual"] == "INHABILITADO"){
					$this->estado = 2;
					$this->message = "Inhabilitado";
				}
				else if($data["objeto"]["estadoActual"] == "EXPIRADO"){
					$this->estado = 3;
					$this->message = "Espirado";
				}
				else{
					$this->estado = 4;
					$this->message = "Falló el proceso";
				}
				/**/
			}
			//return $data;
		}
		elseif ($this->metodoPago==2) {
			$data = $this->getStatusKhipu();
			if(isset($data["status"])){
				if($data["status"] == "done"){
					$this->estado = 1;
					$this->message = "Pagado";
				}
				else if($data["status"] == "pending"){
					$this->estado = 0;
					$this->message = "Pendiente";
				}
				else if($data["status"] == "disabled"){
					$this->estado = 2;
					$this->message = "Inhabilitado";
				}
				else if($data["status"] == "expired"){
					$this->estado = 3;
					$this->message = "Espirado";
				}
				else{
					$this->estado = 4;
					$this->message = "Falló el proceso";
				}
				/**/
			}
		}
		
		/*print '<pre>';
		print_r($this);
		print '</pre>';*/
	}
	
	public function getStatusKhipu() {
		$receiverId = $this->receiverId; //Khipu prueba david91
		$secretKey = $this->secretKey; //khipu prueba david91
		$data = json_decode($this->atributosPago);
		//return $data;
		$configuration = new \Khipu\Configuration();
		$configuration->setReceiverId($receiverId);
		$configuration->setSecret($secretKey);
		// $configuration->setDebug(true);
		
		$client = new \Khipu\ApiClient($configuration);
		$payments = new \Khipu\Client\PaymentsApi($client);
		try {
			$response = $payments->paymentsIdGet($data->payment_id);
			$resp = [
				'payment_id'=>$response->offsetGet("payment_id"),
				'payment_url'=>$response->offsetGet("payment_url"),
				//'simplified_transfer_url'=>$response->offsetGet("simplified_transfer_url"),
				//'transfer_url'=>$response->offsetGet("transfer_url"),
				'app_url'=>$response->offsetGet("app_url"),
				//'ready_for_terminal'=>$response->offsetGet("ready_for_terminal"),
				//'notification_token'=>$response->offsetGet("notification_token"),
				'conciliation_date'=>isset($response->conciliation_date) ? $response->offsetGet("conciliation_date")->format("Y-m-d H:i:s") : null,
				'expires_date'=>$response->offsetGet("expires_date")->format("Y-m-d H:i:s"),
				'status'=>$response->offsetGet("status"),
				'payer_name'=>$response->offsetGet("payer_name"),
				'payer_email'=>$response->offsetGet("payer_email"),
				'transaction_id'=>$response->offsetGet("transaction_id"),
			];
			//return $response;
			return $resp;
			//print $response->offsetGet("status");
			//print_r($data);
			
		} catch (\Khipu\ApiException $e) {
			return print_r($e->getResponseBody(), TRUE); exit();
		}
	}
	public function deletPaySip() {
		//print "------------";
		if($this->estado!=1){
			//print $this->estado." ***";
			$ps = new \backend\models\PagoSip();
			$ps->inhabilitarPago($this->codigoPago);
			$this->delete();
			return true;
		}
		return false;
		/*print '<pre>';
		 print_r($this);
		 print '</pre>';*/
	}
}
