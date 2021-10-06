<?php

namespace api\controllers;

use yii\filters\auth\CompositeAuth;
use yii\filters\auth\HttpBasicAuth;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\auth\QueryParamAuth;
use api\models\Users;
use api\models\SignupForm;
use Yii;

/**
 * Site controller
 */
class ConfirmarController extends \yii\rest\ActiveController {
	public $modelClass = 'api\models\Users';
	public $serializer = [ 
			'class' => 'yii\rest\Serializer',
			'collectionEnvelope' => 'items'
	];
	protected function verbs() {
		return [ 
				'index' => [ 
						'GET',
						'HEAD'
				],
				'view' => [ 
						'GET',
						'HEAD'
				],
				'create' => [ 
						'POST'
				],
				'update' => [ 
						'PUT',
						'PATCH'
				],
				'delete' => [ 
						'DELETE'
				]
			// 'register' => ['POST','OPTIONS']
		];
	}
	public function behaviors() {
		return [ 
			'authenticator' => [ 
				'class' => CompositeAuth::className (),
				'except' => [ 
					'login',
					'resetpassword',
					'pagosip',
					'signup',
					'check-login',
					'khipu'
				],
				'authMethods' => [ 
					HttpBasicAuth::className (),
					HttpBearerAuth::className (),
					QueryParamAuth::className ()
				]
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				'rules' => [ 
					[ 
						'actions' => [ 
							'login',
							'error',
							'create',
							'pagosip',
							'check-login',
							'khipu'
						],
						'allow' => true
					],
					[ 
							// 'actions' => ['me', 'view', 'index', 'update'],
						'allow' => true,
						'roles' => [ '@' ]
					]
				],

				'denyCallback' => function ($rule, $action) {
					throw new \yii\web\ForbiddenHttpException ( 'No tienes permiso para acceder a esta página' );
				}
			],
			'corsFilter' => [ 
				'class' => \yii\filters\Cors::className (),
				'cors' => [ 
					// restrict access to domains:
					'Origin' => [ 
						//'*'
						'http://192.168.100.177',
						'https://burton-express.firebaseapp.com',
						'https://localhost:8080',
						'http://d91.conectica.bo'
					],
					'Access-Control-Request-Headers' => [ 
						'Origin',
						'X-Requested-With',
						'Content-Type',
						'accept',
						'Authorization'
					],
					'Access-Control-Request-Method' => [ 
						'POST'
					],
					'Access-Control-Allow-Credentials' => true,
					'Access-Control-Max-Age' => 3600, // Cache (seconds)
					'Access-Control-Request-Method' => [ 
						'GET',
						'POST',
						'PUT',
						'PATCH',
						'DELETE',
						'HEAD',
						'OPTIONS'
					],
					'Access-Control-Request-Headers' => [ '*' ]
				]
			]
		];
	}
	public function actions() {
		header ( 'Access-Control-Allow-Origin: *' );
		header ( "Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept" );
		$actions = parent::actions ();
		unset ( $actions ['create'] );
		unset ( $actions ['update'] );
		unset ( $actions ['view'] );
		unset ( $actions ['index'] );
		return $actions;
	}
	
	public function actionPagosip() {
		$token = null;
		$headers = apache_request_headers();
		$user = [null, null];
		if(isset($headers['Authorization'])){
			$str = str_replace("Basic ", "", $headers["Authorization"]);
			$user = base64_decode($str);
			$user = explode(":", $user);
		}
		$login = new \api\models\LoginForm ();
		$login->username = $user [0];
		$login->password = $user [1];
		//print $user[1]; exit();
		if ($user = $login->login ()) {
			$data = json_decode ( file_get_contents ( "php://input" ), true );
			if(isset($data["alias"])){
				$codigoPago = $data["alias"];
				$pago =  \backend\models\Pago::findOne(["codigoPago"=>$codigoPago]);
				//print_r($pago); exit();
				if($pago!==null){
					$pago->estado = 1;
					$pago->save();
					if($pago->razonPago==1){
						$model = \backend\models\Pedido::findOne($pago->razonPago_id);
						if($model->estado == 1 && $model->codigo_transac==""){
							$cartList = \backend\models\Carro::find()
							->select("p.codigo AS code, precio AS price,cantidad AS q, (cantidad*precio) AS subtotal")
							->innerJoin(["p"=>"alcos_producto"], "producto_id=p.id")
							->andWhere(['pedido_id'=>$model->id])->asArray()->all();
							
							$desc = 0;
							if(is_numeric($model->detallepromocion)){
								$tt=array_column($cartList, "subtotal");
								$totald = array_sum($tt);
								$desc = ($model->detallepromocion/$totald)-1;
								$desc = abs($desc);
								//print $desc;
							}
							$user = $model->user;
							$data = [
									'codClient' => $user->otros,
									'cart' => json_encode ( $cartList ),
									'desc' => $desc
							];
							
							$token = md5($user->password);
							$response = \backend\models\ApiRest::sendPost ( 'service/cartbuy', $data, $token );
							if(isset($response["code"]) && $response["code"] == 1){
								if(isset($response["response"]["codeSai"]))
									$model->estado = isset($response["response"]["status"]) && $response["response"]["status"]==0?1:0;
									$model->codigo_transac = isset($response["response"]["codews"])? $response["response"]["codews"]:null;
									$model->codigoSai = isset($response["response"]["codeSai"])? $response["response"]["codeSai"] : null;
									$model->save();
									//print $message;
							}
							
						}
					}
					else if($pago->razonPago==2){
						$model = \backend\models\Cobros::findOne($pago->razonPago_id);
						if($model->estado == 0 && $model->codigoTransac==""){
							$sql = "SELECT nroCxC, importeTotal, saldoImporte, monto FROM alcos_cobros_item WHERE cobros_id = ".$model->id;
							$payItem = Yii::$app->db->createCommand($sql)->queryAll();
							
							$desc = 0;							
							$user = $model->user;
							$viaCobro = 4; //4:abono QR, 5: tarjeta credito
							//$tipoPago = ["fechaAbn"=>"", "tipoTrj"=>"", "importepg"=>""]; //datos tarjeta debito
							$tipoPago = ["nrocta"=>"001336-002-2", "banco"=>"1"];
							$data = [
									'codClient' => $user->otros,
									'idrbo'=>$model->id,
									'viaPago'=>$viaCobro,
									'tipoPago'=>json_encode($tipoPago),
									'items' => json_encode ( $payItem ),
									'desc' => $desc
							];
							/*print "bien <pre>";
							print_r($data);
							exit();*/
							$token = md5($user->password);
							$response = \backend\models\ApiRest::sendPost ( 'service/pgcredit', $data, $token );
							//print_r($response); exit();
							if(isset($response["code"]) && $response["code"] == 1){
								if(isset($response["response"]["codeSai"]))
									$model->estado = isset($response["response"]["status"]) && isset($response["response"]["codews"])?1:0;
									$model->codigoTransac = isset($response["response"]["codews"])? $response["response"]["codews"]:null;
									$model->codigoSai = isset($response["response"]["codeSai"])? $response["response"]["codeSai"] : null;
									$model->save();
									//print $message;
							}
							
						}
					}
					
					return [
							"codigo" => "0000",
							"mensaje" => "Registro Exitoso"
					];
				}
			}
			
			//print_r($pago); print "****"; exit();
			/*return [
				"codigo" => "0000",
				"mensaje" => "Registro Exitoso"
			];*/
		} else {
			return "Error login";
		}
	}
	public function actionKhipu($id = null) {
		$api_version = $_POST["api_version"];
		$notification_token = $_POST["notification_token"];
		try {
			if ($api_version == '1.3') {
				$pg = new \backend\models\Pago();
				$configuration = new \Khipu\Configuration();
				$configuration->setSecret($pg->secretKey);
				$configuration->setReceiverId($pg->receiverId);
				// $configuration->setDebug(true);
				
				$client = new \Khipu\ApiClient($configuration);
				$payments = new \Khipu\Client\PaymentsApi($client);
				
				$response = $payments->paymentsGet($notification_token);
				if ($response->getReceiverId() == $pg->receiverId && $response->getStatus() == 'done') {
					$transId = $response->getTransactionId();
					$pago =  $pg->findOne(["codigoPago"=>$transId]);
					if($pago!==null){
						//print_r($pago);
						//print $pago->codigoPago." ".$notification_token; exit();
						$pago->estado = 1;
						$pago->save();
						if($pago->razonPago==1){
							$model = \backend\models\Pedido::findOne($pago->razonPago_id);
							if($model->estado == 1 && $model->codigo_transac==""){
								$cartList = \backend\models\Carro::find()
								->select("p.codigo AS code, precio AS price,cantidad AS q, (cantidad*precio) AS subtotal")
								->innerJoin(["p"=>"alcos_producto"], "producto_id=p.id")
								->andWhere(['pedido_id'=>$model->id])->asArray()->all();
								
								$desc = 0;
								if(is_numeric($model->detallepromocion)){
									$tt=array_column($cartList, "subtotal");
									$totald = array_sum($tt);
									$desc = ($model->detallepromocion/$totald)-1;
									$desc = abs($desc);
									//print $desc;
								}
								$user = $model->user;
								$data = [
										'codClient' => $user->otros,
										'cart' => json_encode ( $cartList ),
										'desc' => $desc
								];
								
								$token = md5($user->password);
								$response = \backend\models\ApiRest::sendPost ( 'service/cartbuy', $data, $token );
								if(isset($response["code"]) && $response["code"] == 1){
									if(isset($response["response"]["codeSai"]))
										$model->estado = isset($response["response"]["status"]) && $response["response"]["status"]==0?1:0;
										$model->codigo_transac = isset($response["response"]["codews"])? $response["response"]["codews"]:null;
										$model->codigoSai = isset($response["response"]["codeSai"])? $response["response"]["codeSai"] : null;
										$model->save();
										//print $message;
								}
								
							}
						}
						else if($pago->razonPago==2){
							//print 2; exit();
							$model = \backend\models\Cobros::findOne($pago->razonPago_id);
							if($model->estado == 0 && $model->codigoTransac==""){
								/*print "<pre>";
								print_r($model); exit();
								print "</pre>";*/
								$sql = "SELECT nroCxC, importeTotal, saldoImporte, monto FROM alcos_cobros_item WHERE cobros_id = ".$model->id;
								$payItem = Yii::$app->db->createCommand($sql)->queryAll();
								
								$desc = 0;
								$user = $model->user;
								$viaCobro = 4; //4:abono QR, 5: tarjeta credito
								//$tipoPago = ["fechaAbn"=>"", "tipoTrj"=>"", "importepg"=>""]; //datos tarjeta debito
								$tipoPago = ["nrocta"=>"001336-002-2", "banco"=>"1"];
								$data = [
										'codClient' => $user->otros,
										'idrbo'=>$model->id,
										'viaPago'=>$viaCobro,
										'tipoPago'=>json_encode($tipoPago),
										'items' => json_encode ( $payItem ),
										'desc' => $desc
								];
								/*print "bien <pre>";
								 print_r($data);
								 exit();*/
								$token = md5($user->password);
								$response = \backend\models\ApiRest::sendPost ( 'service/pgcredit', $data, $token );
								//print_r($response); exit();
								if(isset($response["code"]) && $response["code"] == 1){
									if(isset($response["response"]["codeSai"]))
										$model->estado = isset($response["response"]["status"]) && isset($response["response"]["codews"])?1:0;
										$model->codigoTransac = isset($response["response"]["codews"])? $response["response"]["codews"]:null;
										$model->codigoSai = isset($response["response"]["codeSai"])? $response["response"]["codeSai"] : null;
										$model->save();
										//print $message;
								}
								
							}
						}
						
						return [
								"code" => "200",
								"message" => "Registro Exitoso"
						];
					}
				} else {
					// receiver_id no coincide
					print "receiver_id no coincide";
				}
			} else {
				// Usar versión anterior de la API de notificación
			}
		} catch (\Khipu\ApiException $exception) {
			print_r($exception->getResponseObject());
		}
	}
}