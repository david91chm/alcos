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
class ConfirmarController extends \yii\rest\ActiveController
{

	public $modelClass = 'api\models\Users';

	public $serializer = [
		'class' => 'yii\rest\Serializer',
		'collectionEnvelope' => 'items'
	];

	protected function verbs()
	{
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

	public function behaviors()
	{
		return [
			'authenticator' => [
				'class' => CompositeAuth::className(),
				'except' => [
					'login',
					'resetpassword',
					'pagosip',
					'signup',
					'check-login',
					'khipu'
				],
				'authMethods' => [
					HttpBasicAuth::className(),
					HttpBearerAuth::className(),
					QueryParamAuth::className()
				]
			],
			'access' => [
				'class' => \yii\filters\AccessControl::className(),
				'rules' => [
					[
						'actions' => [
							'login',
							'error',
							'pagosip',
							'pagosip',
							'check-login',
							'khipu'
						],
						'allow' => true
					],
					[
						// 'actions' => ['me', 'view', 'index', 'update'],
						'allow' => true,
						'roles' => [
							'@'
						]
					]
				],

				'denyCallback' => function ($rule, $action) {
					throw new \yii\web\ForbiddenHttpException('No tienes permiso para acceder a esta página');
				}
			],
			'corsFilter' => [
				'class' => \yii\filters\Cors::className(),
				'cors' => [
					// restrict access to domains:
					'Origin' => [
						// '*'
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
					'Access-Control-Request-Headers' => [
						'*'
					]
				]
			]
		];
	}

	public function actions()
	{
		header('Access-Control-Allow-Origin: *');
		header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept");
		$actions = parent::actions();
		unset($actions['create']);
		unset($actions['update']);
		unset($actions['view']);
		unset($actions['index']);
		return $actions;
	}

	public function actionPagosip(){
		$token = null;
		$headers = apache_request_headers();
		$user = [
			null,
			null
		];
		if (isset($headers['Authorization'])) {
			$str = str_replace("Basic ", "", $headers["Authorization"]);
			$user = base64_decode($str);
			$user = explode(":", $user);
		}
		// exit();
		$login = new \api\models\LoginForm();
		$login->username = $user[0];
		$login->password = $user[1];
		/*print_r($user);
		exit();*/
		$msgt = "";
		if ($user = $login->login()) {

			$data = json_decode(file_get_contents("php://input"), true);
			$msgt = "login ok";
			if (isset($data["alias"])) {
				$codigoPago = $data["alias"];
				$pago = \backend\models\Pago::findOne([
					"codigoPago" => $codigoPago
				]);
				$msgt = "get Alias ".$data["alias"];
				//print_r($pago); exit();
				if ($pago !== null) {
					$pago->estado = 1;
					$pago->save();
					$msgt = "Pago Id: ".$pago->id;
					//print_r($pago->attributes); exit();
					if ($pago->razonPago == 1) {
					    $model = \backend\models\Pedido::findOne($pago->razonPago_id);
					    $msgt = "Pago Id: ".$pago->id." estado: ".$pago->estado;
					    //$model->codigoSai = 'gdfg';
					    /*print_r($model->attributes); exit();*/
						if ($model->estado == 0) { // ojo
							//print $pago->razonPago_id; exit();
							$msgt = "Pedido Id: ".$model->id." - Estado: ".$model->estado.";";
							$cartList = \backend\models\Carro::find()->select("p.codigo AS code, p.nombre AS name, precio AS price, cantidad AS q, (cantidad*precio) AS subtotal, dsc")
								->innerJoin([
								"p" => "alcos_producto"
							], "producto_id=p.id")
								->andWhere([
								'pedido_id' => $model->id
							])
								->asArray()
								->all();

							$desc = 0;
							$dsctotal = array_sum(array_column($cartList, "dsc"));
							$total = array_sum(array_column($cartList, "subtotal"));
							if ($dsctotal) {
								$a = $total - $dsctotal;
								$desc = round(($a / $total), 4);
							}

							$user = $model->user;
							$un = \backend\models\Unidadnegocio::getUnidadNegocio($model->usuario_id, false);
							$data = [
								'codClient' => $user->otros,
								'cart' => json_encode($cartList),
								'dsc' => $desc,
								'codven' => isset($un["vendedor_web"])?$un["vendedor_web"]:null
							];
                            /*print_r($data);
                            exit();*/
							$token = md5($user->password);
							$response = \backend\models\ApiRest::sendPost('service/cartbuy', $data, $token);
							//print_r($response); exit();
							if (isset($response["code"]) && $response["code"] == 1) {
								if (isset($response["response"]["codeSai"])) {
									$model->estado = isset($response["response"]["codews"]) ? 1 : 0;
									$model->codigo_transac = isset($response["response"]["codews"]) ? $response["response"]["codews"] : null;
									$model->codigoSai = isset($response["response"]["codeSai"]) ? $response["response"]["codeSai"] : null;
									$model->save();
									$msgt = "SAI ";
								}
								// print $message;
							}
							$sql = "SELECT pu1.usuario_id, pu1.unidad_negocio_id, pu.usuario_id, pu.sendMail, u.username, u.tipo_user, u.status, p.first_name, p.last_name, p.email FROM alcos_pertenece_unegocio pu1 INNER JOIN alcos_pertenece_unegocio pu ON pu.unidad_negocio_id=pu1.unidad_negocio_id INNER JOIN dmc_user u ON pu.usuario_id=u.idu INNER JOIN dmc_person p ON u.persona_id=p.idp WHERE pu.sendMail=1 AND u.status=1 AND pu1.usuario_id = :idu";
							$data = Yii::$app->db->createCommand($sql, [":idu"=>$model->usuario_id])->queryAll();
							if($data){
								$emails = array_column($data, 'email');
								$user = $model->user;
								Yii::$app->mailer->compose(['html'=>'layouts/pedido'], ['cartList'=>$cartList, 'model'=>$model, 'codePay'=>$pago->codigoPago])
								->setTo($emails)
								->setFrom([ 'ventas@grupoalcos.com' => 'Pedido Grupo Alcos S.A.'])
								->setSubject('Pedido Realizado Cod. '.($model->codigo_transac?$model->codigo_transac:'Pendiente'))
								//->setHtmlBody('<h1>Nota de Venta</h1>')
								->send();
								$msgt .= "Correo enviado";
								//print_r($data); exit();
							}
							// print_r($response); exit();
						}
					} else if ($pago->razonPago == 2) {
						$model = \backend\models\Cobros::findOne($pago->razonPago_id);
						$msgt = "cobro - ".$pago->id;
						if ($model->estado == 0 ) {
							$sql = "SELECT nroCxC, importeTotal, saldoImporte, monto, nroFac FROM alcos_cobros_item WHERE cobros_id = " . $model->id;
							$payItem = Yii::$app->db->createCommand($sql)->queryAll();

							$desc = 0;
							$user = $model->user;
							$viaCobro = 4; // 4:abono QR, 5: tarjeta credito
							               // $tipoPago = ["fechaAbn"=>"", "tipoTrj"=>"", "importepg"=>""]; //datos tarjeta debito
							$tipoPago = [
								"nrocta" => "001336-002-2",
								"banco" => "1"
							];
							$un = \backend\models\Unidadnegocio::getUnidadNegocio($model->user_id, false);
							$data = [
								'codClient' => $user->otros,
								//'idrbo' => "web-".$model->id,
								'idrbo'=>$pago->codigoPago,
								'viaPago' => $viaCobro,
								'tipoPago' => json_encode($tipoPago),
								'items' => json_encode($payItem),
								'dsc' => $desc,
								'codven' => isset($un["vendedor_web"])?$un["vendedor_web"]:null
							];
							/*
							 * print "bien <pre>";
							 * print_r($data);
							 * exit();
							 */
							$token = md5($user->password);
							$dateval = \backend\models\ApiRest::sendPost ( 'service/date', $token );
							//$dateval = \backend\models\ApiRest::sendPost ( 'service/date', '091f64c2a6934d1d48fc38a0b1a2e3cd' );
                        	$dateval = $dateval["response"];
                        	$datetoday = date("Y-m-d");
                        	$dateSai = substr($dateval, 0, 10);
                        	if($datetoday<=$dateSai){
    							
    							$response = \backend\models\ApiRest::sendPost('service/pgcredit', $data, $token);
    							// print_r($response); exit();
    							if (isset($response["code"]) && $response["code"] == 1) {
    								//if (isset($response["response"]["codeSai"]))
    								$model->estado = isset($response["response"]["codews"]) ? 1 : 0;
    								$model->codigoTransac = isset($response["response"]["codews"]) ? $response["response"]["codews"] : null;
    								$model->codigoSai = isset($response["response"]["codeSai"]) ? $response["response"]["codeSai"] : null;
    								$model->save();
    								// print $message;
    							}
                        	}
							
							$sql = "SELECT pu1.usuario_id, pu1.unidad_negocio_id, pu.usuario_id, pu.sendMail, u.username, u.tipo_user, u.status, p.first_name, p.last_name, p.email FROM alcos_pertenece_unegocio pu1 INNER JOIN alcos_pertenece_unegocio pu ON pu.unidad_negocio_id=pu1.unidad_negocio_id INNER JOIN dmc_user u ON pu.usuario_id=u.idu INNER JOIN dmc_person p ON u.persona_id=p.idp WHERE pu.sendMail=1 AND u.status=1 AND pu1.usuario_id = :idu";
							$data = Yii::$app->db->createCommand($sql, [":idu"=>$model->user_id])->queryAll();
							if($data){
								$emails = array_column($data, 'email');
								$user = $model->user;
								Yii::$app->mailer->compose(['html'=>'layouts/cobranza'], ['payItem'=>$payItem, 'model'=>$model, 'codePay'=>$pago->codigoPago])
								->setTo($emails)
								->setFrom([ 'ventas@grupoalcos.com' => 'Cobranza Grupo Alcos S.A.'])
								->setSubject('Cobranza Realizado Cod. '.($model->codigoTransac?$model->codigoTransac:'Pendiente'))
								//->setSubject('Pedido Realizado Cod. '.($model->codigo_transac?$model->codigo_transac:'Pendiente'))
								//->setHtmlBody('<h1>Nota de Venta</h1>')
								->send();
								$msgt = "Correo enviado";
							}
						}
					}

					return [
						"codigo" => "0000",
						"mensaje" => "Registro Exitoso - ".$msgt
					];
				}
			}

			// print_r($pago); print "****"; exit();
			/*
			 * return [
			 * "codigo" => "0000",
			 * "mensaje" => "Registro Exitoso"
			 * ];
			 */
		} else {
			return "Error login";
		}
	}

	public function actionKhipu($id = null){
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
					$pago = $pg->findOne([
						"codigoPago" => $transId
					]);
					if ($pago !== null) {
						//print_r($pago->attributes); exit();
						// print $pago->codigoPago." ".$notification_token; exit();
						$pago->estado = 1;
						$pago->save();
						if ($pago->razonPago == 1) {
							$model = \backend\models\Pedido::findOne($pago->razonPago_id);
							if ($model->estado == 0 && $model->codigoSai === null) {
								$cartList = \backend\models\Carro::find()->select("p.codigo AS code, p.nombre AS name, precio AS price, cantidad AS q, (cantidad*precio) AS subtotal, dsc")
									->innerJoin([
									"p" => "alcos_producto"
								], "producto_id=p.id")
									->andWhere([
									'pedido_id' => $model->id
								])
									->asArray()
									->all();

								$desc = 0;
								$dsctotal = array_sum(array_column($cartList, "dsc"));
								$total = array_sum(array_column($cartList, "subtotal"));
								if ($dsctotal) {
									$a = $total - $dsctotal;
									$desc = round(($a / $total), 4);
								}
								$user = $model->user;
								$data = [
									'codClient' => $user->otros,
									'cart' => json_encode($cartList),
									'dsc' => $desc
								];

								$token = md5($user->password);
								//print_r($cartList); exit();
								$response = \backend\models\ApiRest::sendPost('service/cartbuy', $data, $token);
								if (isset($response["code"]) && $response["code"] == 1) {
									if (isset($response["response"]["codeSai"]))
										$model->estado = isset($response["response"]["status"]) && $response["response"]["status"] == 0 ? 1 : 0;
									$model->codigo_transac = isset($response["response"]["codews"]) ? $response["response"]["codews"] : null;
									$model->codigoSai = isset($response["response"]["codeSai"]) ? $response["response"]["codeSai"] : null;
									$model->save();
									$sql = "SELECT pu1.usuario_id, pu1.unidad_negocio_id, pu.usuario_id, pu.sendMail, u.username, u.tipo_user, u.status, p.first_name, p.last_name, p.email FROM alcos_pertenece_unegocio pu1 INNER JOIN alcos_pertenece_unegocio pu ON pu.unidad_negocio_id=pu1.unidad_negocio_id INNER JOIN dmc_user u ON pu.usuario_id=u.idu INNER JOIN dmc_person p ON u.persona_id=p.idp WHERE pu.sendMail=1 AND u.status=1 AND pu1.usuario_id = :idu";
									$data = Yii::$app->db->createCommand($sql, [":idu"=>$model->usuario_id])->queryAll();
									if($data){
										$emails = array_column($data, 'email');
										$user = $model->user;
										Yii::$app->mailer->compose(['html'=>'layouts/pedido'], ['cartList'=>$cartList, 'model'=>$model])
										->setTo($emails)
										->setFrom([ 'ventas@grupoalcos.com' => 'Pedido Grupo Alcos S.A.'])
										->setSubject('Pedido Realizado Cod. '.$model->codigo_transac)
										//->setHtmlBody('<h1>Nota de Venta</h1>')
										->send();
									}
									// print $message;
								}
							}
						} else if ($pago->razonPago == 2) {
							//print 2; exit();
							$model = \backend\models\Cobros::findOne($pago->razonPago_id);
							if ($model->estado == 0 && $model->codigoSai === null) {
								
								$sql = "SELECT nroCxC, importeTotal, saldoImporte, monto, nroFac FROM alcos_cobros_item WHERE cobros_id = " . $model->id;
								$payItem = Yii::$app->db->createCommand($sql)->queryAll();

								$desc = 0;
								$user = $model->user;
								$viaCobro = 4; // 4:abono QR, 5: tarjeta credito
								               // $tipoPago = ["fechaAbn"=>"", "tipoTrj"=>"", "importepg"=>""]; //datos tarjeta debito
								$tipoPago = [
									"nrocta" => "001336-002-2",
									"banco" => "1"
								];
								$data = [
									'codClient' => $user->otros,
									'idrbo' => $model->id,
									'viaPago' => $viaCobro,
									'tipoPago' => json_encode($tipoPago),
									'items' => json_encode($payItem),
									'dsc' => $desc
								];
								
								$token = md5($user->password);
								$response = \backend\models\ApiRest::sendPost('service/pgcredit', $data, $token);
								// print_r($response); exit();
								if (isset($response["code"]) && $response["code"] == 1) {
									if (isset($response["response"]["codeSai"]))
										$model->estado = isset($response["response"]["status"]) && isset($response["response"]["codews"]) ? 1 : 0;
									$model->codigoTransac = isset($response["response"]["codews"]) ? $response["response"]["codews"] : null;
									$model->codigoSai = isset($response["response"]["codeSai"]) ? $response["response"]["codeSai"] : null;
									$model->save();
									$sql = "SELECT pu1.usuario_id, pu1.unidad_negocio_id, pu.usuario_id, pu.sendMail, u.username, u.tipo_user, u.status, p.first_name, p.last_name, p.email FROM alcos_pertenece_unegocio pu1 INNER JOIN alcos_pertenece_unegocio pu ON pu.unidad_negocio_id=pu1.unidad_negocio_id INNER JOIN dmc_user u ON pu.usuario_id=u.idu INNER JOIN dmc_person p ON u.persona_id=p.idp WHERE pu.sendMail=1 AND u.status=1 AND pu1.usuario_id = :idu";
									$data = Yii::$app->db->createCommand($sql, [":idu"=>$model->user_id])->queryAll();
									if($data){
										$emails = array_column($data, 'email');
										$user = $model->user;
										Yii::$app->mailer->compose(['html'=>'layouts/cobranza'], ['payItem'=>$payItem, 'model'=>$model])
										->setTo($emails)
										->setFrom([ 'ventas@grupoalcos.com' => 'Cobranza Grupo Alcos S.A.'])
										->setSubject('Cobranza Grupo Alcos Cod. '.$model->codigoTransac)
										//->setHtmlBody('<h1>Nota de Venta</h1>')
										->send();
									}
									// print $message;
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
					return "receiver_id no coincide";
				}
			} else {
				// Usar versión anterior de la API de notificación
			}
		} catch (\Khipu\ApiException $exception) {
			print_r($exception->getResponseObject());
		}
	}
}