<?php
namespace backend\models;

use Yii;

class ApiRest{
	//public $urlWS = 'http://172.16.1.8/alcosapi/web/service/listclient?access-token=211aae00a3bdcb582c884f633926db84';
	public static $protocol = 'http';
	public static $server = '181.115.145.125:8081';
	public static $path = '/pruebas'; //public static $path = 'alcosapi/web/';
	//public $urlRest = 'http://172.16.1.8/alcosapi/web/';
	public static function data($token, $route, $data=[]){
		//$urlRest = 'http://172.16.1.8/alcosapi/web/';
		$urlRest = 'http://181.115.145.125:8081/';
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

		$urlRest = self::$protocol.'://'.self::$server.self::$path;
		
		$urlRest .= "/".$route;
		if($token){
			$urlRest .= '?access-token='.$token;
		}
		$cockie = \Yii::$app->request->cookies;
		$cockie = $cockie["_csrf-frontend"];
		//print_r($urlRest); exit();
		$headers = [
			//"Content-Type: application/x-www-form-urlencoded",
			"User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:77.0) Gecko/20100101 Firefox/77.0",
			"Accept: text/html,application/xhtml+xml,application/xml;q=0.9,image/webp,*/*;q=0.8",
			"Accept-Language: es,en-US;q=0.8,es-ES;q=0.5,en;q=0.3",
			"Accept-Encoding: gzip, deflate",
			"Connection: keep-alive",
			"Cookie: _csrf=".$cockie."",
			"Upgrade-Insecure-Requests: 1",
			"Host: 200.87.107.245:8081",
			"Pragma: no-cache",
			"Cache-Control: no-cache",
			//"Origin: https://alcosx.conectica.bo",
			//"Authorization: Basic YmFuY29iaXNhOkFkbWluMjAxNw==",
			"Access-Control-Allow-Origin: *"
		];
		
		
		/*$curl = curl_init();
		curl_setopt_array($curl, array(
				CURLOPT_URL => $urlRest,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => "POST",
				CURLOPT_POSTFIELDS => "codClient=2111012",
				CURLOPT_HTTPHEADER => array(
					"Content-Type: application/x-www-form-urlencoded",
					//"Cookie: _csrf=4f0464dd877ab9ab1f76a4ba1e45ec9d4b799065ed20509d421603a203ff81dea%3A2%3A%7Bi%3A0%3Bs%3A5%3A%22_csrf%22%3Bi%3A1%3Bs%3A32%3A%22VdgbE-SHIonyHGhWdQwYUE7a58ypOivl%22%3B%7D"
				),
				CURLOPT_COOKIE => ""
		));
		$response = curl_exec($curl);
		
		curl_close($curl);
		echo $response;
		exit();*/
		//print '<pre>';
		//print_r($headers);
		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,$urlRest);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
		curl_setopt($ch, CURLOPT_POSTFIELDS,$data);
		curl_setopt($ch, CURLOPT_HTTPHEADER,$headers);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$status=curl_getinfo($ch,CURLINFO_HTTP_CODE);
		$result = curl_exec($ch);
		if(curl_errno($ch)){
			echo "Curl errorno: ".curl_errno($ch)."<br>";
			echo 'Curl error: ' . $status;
		}
		
		curl_close ($ch);
		//print_r($result); exit();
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
}