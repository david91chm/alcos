<?php
namespace backend\models;

use Yii;

class PagoSip{
	//public $urlWS = 'http://172.16.1.8/alcosapi/web/service/listclient?access-token=211aae00a3bdcb582c884f633926db84';
	private $protocol;
	private $server; //pruebas
	private $port;
	private $apiKey;
	private $apiServis;
	private $username;
	private $password;
	private $path;
	private $data = [];
	private $headers = [];
	public  $token;
	function __construct() {
		/********************Pruebas*************/
		/*$this->protocol = 'https';
		$this->server = 'dev-sip.mc4.com.bo';
		$this->port = '8443';
		$this->apiKey = '4cd86599b4d5c71cd9d1ebbf79186512b074aeb930036ff6';
		$this->username = 'grupoalc';
		$this->password = 'lmCOS174dm1n*';
		$this->apiServis = 'e6b150cf86e4c893806d5d2fc14164005e09950e1aff0df5';
		$this->token = null;*/
		
		/********************Producción*************/
		$this->protocol = 'https';
		$this->server = 'sip.mc4.com.bo';
		$this->port = '8443';
		$this->apiKey = 'a27d44066b87fa34dd1a5cb53f5f5e101769a127f689122e';
		$this->username = 'grupoalc';
		$this->password = 'lmCOS174dm1n';
		$this->apiServis = '7796dfcaffb0aecd6a9c0004cb918a8ec8832f2ae751ede9';
		$this->token = null;
	}
	
	public function generarToken(){
		$this->path = "autenticacion/v1/generarToken";
		$this->headers = [
			"apikey: ".$this->apiKey."",
			"Content-Type: application/json",
			"Content-Type: text/plain"
		];
		$this->data = '{
			"username":"'.$this->username.'",
			"password":"'.$this->password.'"
		}'; 
		
		$data = $this->sendSip();
		if (isset($data["objeto"]["token"])) {
			$this->token = $data["objeto"]["token"];
		}
		/*print $this->token;
		exit();*/
	}
	
	public function generarQr($alias, $glosa, $monto, $fechaVnto, $moneda="BOB"){
		if($this->token){
			$this->path = "api/v1/generaQr";
			$this->headers = [
					"apikeyServicio: ".$this->apiServis."",
					"Authorization: Bearer ".$this->token,
					"Content-Type: application/json",
					"Content-Type: text/plain"
			];
			$url = Yii::$app->urlApi->createAbsoluteUrl(["/confirmar/pagosip", "alias"=>$alias], false);
			//$url = "https://alcosx.conectica.bo/api/confirmar/login?alias=".$alias;
			$this->data = '{
				"alias":"'.$alias.'",
				"callback":"'.$url.'",
				"detalleGlosa":"'.$glosa.'",
				"monto":"'.$monto.'",
				"moneda":"'.$moneda.'",
				"fechaVencimiento":"'.$fechaVnto.'"
			}';
			//print $url;
			$data = $this->sendSip();
			/*unset($data["objeto"]["imagenQr"]);
			 print_r($data);
			 exit();
			 $img = $data["objeto"]["imagenQr"];*/
			return $data;
		}
		
	}
	
	public function estadoTransaccion($alias) {
		if(!$this->token){
			$this->generarToken();
		}
		$this->path = "api/v1/estadoTransaccion";
		$this->headers = [
			"apikeyServicio: ".$this->apiServis."",
			"Authorization: Bearer ".$this->token,
			"Content-Type: application/json",
			"Content-Type: text/plain"
		];
		$this->data = '{
			"alias":"'.$alias.'"
		}';
		$resp = $this->sendSip();
		return $resp;
	}
	
	public function inhabilitarPago($alias){
		if(!$this->token){
			$this->generarToken();
		}
		$this->path = "api/v1/inhabilitarPago";
		$this->headers = [
				"apikeyServicio: ".$this->apiServis."",
				"Authorization: Bearer ".$this->token,
				"Content-Type: application/json",
				"Content-Type: text/plain"
		];
		$this->data = '{
			"alias":"'.$alias.'"
		}';
		$resp = $this->sendSip();
		return $resp;
	}
	
	public function sendSip(){
		$urlRest = $this->protocol.'://'.$this->server.':'.$this->port.'/'.$this->path;
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $this->data );
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $this->headers);
		$result = curl_exec($ch);
		if(curl_errno($ch)){
			$msg = curl_error($ch);
			return ['code'=>0, 'messagge'=>$msg];
		}
		curl_close ($ch);
		//$result = file_get_contents($urlRest, false, $context);
		
		if ($result === FALSE) {
			return ['code'=>0, 'messagge'=>"Hubo un error"];
		}
		else{
			$data = json_decode($result, true);
			return $data;
		}
	}
}