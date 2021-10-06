<?php
namespace backend\models;
class ApiRest{
	//public $urlWS = 'http://172.16.1.8/alcosapi/web/service/listclient?access-token=211aae00a3bdcb582c884f633926db84';
	public static $protocol = 'http';
	public static $server = '200.87.107.245:8081';
	public static $path = ''; //public static $path = 'alcosapi/web/';
	//public $urlRest = 'http://172.16.1.8/alcosapi/web/';
	public static function data($token, $route, $data=[]){
		//$urlRest = 'http://172.16.1.8/alcosapi/web/';
		$urlRest = 'http://200.87.107.245:8081/';
		//$data = array ('name' => 'David', 'phone' => '66587');
		$jsonText = json_encode($data);
		//print $jsonText.'<br/>';
		$data = ['codes'=>$jsonText];
		$data = http_build_query($data);
		$opts = array(
		  'http'=>array(
			'method'=>"POST",
			'header'=>"Content-type: application/x-www-form-urlencoded\r\n"
                . "Content-Length: " . strlen($data) . "\r\n",
			'content' => $data
		  )
		);
		//$context = stream_context_create($opts);		
		$context  = stream_context_create($opts);
		$urlData= $urlRest .$route.'?access-token='.$token;
		//$urlWS = 'http://172.16.1.119/alcosbasic/web/service/listclient?access-token=211aae00a3bdcb582c884f633926db84';
		$result = file_get_contents($urlData, false, $context);
		
		if ($result === FALSE) { /* Handle error */
			return ["Hubo un error"];
		}
		else{
			//print '9999';
			$data = json_decode($result, true);
			if($data)
				return $data;
			else
				return [];
			//$listCod = array_column($data, 'codigo_cliente');
			//print_r($result); exit();
		}
	}
	public static function sendPost($route, $var1=null, $var2=null){
		$data = [];
		$token = null;
		if($var1 && is_array($var1))
			$data = $var1;
		if($var1 && is_string($var1))
			$token = $var1;

		if($var2 && is_array($var2))
			$data = $var2;
		if($var2 && is_string($var2))
			$token = $var2;

		$urlRest = self::$protocol.'://'.self::$server.'/'.self::$path;
		
		$urlRest .= $route;
		if($token){
			$urlRest .= '?access-token='.$token;
		}
		
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS,$data);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$result = curl_exec($ch);
		curl_close ($ch);
		//$result = file_get_contents($urlRest, false, $context);
		
		if ($result === FALSE) {
			return ['code'=>0, 'messagge'=>"Hubo un error"];
		}
		else{
			//print '9999';
			$data = json_decode($result, true);
			//print_r($data); exit();
			if($data || is_array($data)){
				//print_r($data);
				$response=null;
				if(isset($data['response'])){
					if(is_array($data['response']))
						$response[]=$data['response'];
					if(is_bool($data['response']))
						$response=$data['response'];
					else{
						$response = $data['response'];
					}
				}
				else{
					$response = $data;
				}
				return ['code'=>1, 'response'=>$response, 'messagge'=>'Respuesta satisfactoria'];
			}
			else{
				return ['code'=>2, 'messagge'=>'Hubo un error en el formato de respuesta Json'];
			}
				
			//$listCod = array_column($data, 'codigo_cliente');
			//print_r($result); exit();
		}
	}
	
	public static function loginSip(){
		$protocol = "https";
		$server = "dev-sip.mc4.com.bo";
		$path = "autenticacion/v1/generarToken";
		$urlRest = $protocol.'://'.$server.':8443/'.$path;		
		$headers = [
			"apikey: 4cd86599b4d5c71cd9d1ebbf79186512b074aeb930036ff6",
			"Content-Type: application/json",
			"Content-Type: text/plain"
		];
		$data = '{
			"username":"grupoalc",
			"password":"lmCOS174dm1n*"
		}';
		//$data = "{\n\t\"username\":\"grupoalc\",\n\t\"password\":\"lmCOS174dm1n*\"\n}";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data );
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$result = curl_exec($ch);
		curl_close ($ch);
		//$result = file_get_contents($urlRest, false, $context);
		
		if ($result === FALSE) {
			return ['code'=>0, 'messagge'=>"Hubo un error en el servidor"];
		}
		else{
			return json_decode($result, true);
		}
	}
	
	public static function generarQr($token, $alias, $glosa, $monto, $fechaVnto, $moneda="BOB"){
		$protocol = "https";
		$server = "dev-sip.mc4.com.bo";
		$path = "api/v1/generaQr";
		$urlRest = $protocol.'://'.$server.':8443/'.$path;
		
		$headers = [
			"apikeyServicio: e6b150cf86e4c893806d5d2fc14164005e09950e1aff0df5",
			"Authorization: Bearer ".$token,
			"Content-Type: application/json",
			"Content-Type: text/plain"
		];
		$data = '{
			"alias":"'.$alias.'",
			"callback":"http://localhost:8080/account/checkout?alias='.$alias.'",
			"detalleGlosa":"'.$glosa.'",
			"monto":"'.$monto.'",
			"moneda":"'.$moneda.'",
			"fechaVencimiento":"'.$fechaVnto.'"
		}';
		//$data = "{\n\t\"username\":\"grupoalc\",\n\t\"password\":\"lmCOS174dm1n*\"\n}";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data );
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$result = curl_exec($ch);
		curl_close ($ch);
		//$result = file_get_contents($urlRest, false, $context);
		
		if ($result === FALSE) {
			return ['code'=>0, 'messagge'=>"Hubo un error"];
		}
		else{
			$data = json_decode($result, true);
			//print_r($data);
			
			$img = $data["objeto"]["imagenQr"];
			//print '<img src="data:image/png;base64, '.$img.'" alt="No image" />';
			return $img;
		}
	}
	public static function inhabilitarPago($token, $alias){
		$protocol = "https";
		$server = "dev-sip.mc4.com.bo";
		$path = "api/v1/inhabilitarPago";
		$urlRest = $protocol.'://'.$server.':8443/'.$path;
		
		$headers = [
			"apikeyServicio: e6b150cf86e4c893806d5d2fc14164005e09950e1aff0df5",
			"Authorization: Bearer ".$token,
			"Content-Type: application/json",
			"Content-Type: text/plain"
		];
		$data = '{
			"alias":"'.$alias.'"
		}';
		//$data = "{\n\t\"username\":\"grupoalc\",\n\t\"password\":\"lmCOS174dm1n*\"\n}";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data );
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$result = curl_exec($ch);
		curl_close ($ch);
		//$result = file_get_contents($urlRest, false, $context);
		
		if ($result === FALSE) {
			return ['code'=>0, 'messagge'=>"Hubo un error"];
		}
		else{
			$data = json_decode($result, true);			
			print_r($data);
		}
	}
	
	public static function sendSip($path, $headers, $data){
		$protocol = "https";
		$server = "dev-sip.mc4.com.bo";
		$port = "8443";
		$path = "endpoint/confirmaPago";
		$urlRest = $protocol.'://'.$server.':'.$port.'/'.$path;
		
		/*$headers = [
			"username: grupoalc",
			"password: lmCOS174dm1n*",
			"Content-Type: application/json",
			"Content-Type: text/plain"
		];
		$data = '{
			"alias":"'.$alias.'"
		}';*/
		//$data = "{\n\t\"username\":\"grupoalc\",\n\t\"password\":\"lmCOS174dm1n*\"\n}";
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		//curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $data );
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		$result = curl_exec($ch);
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