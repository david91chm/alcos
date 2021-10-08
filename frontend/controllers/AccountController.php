<?php
namespace frontend\controllers;

use backend\modules\user\models\User;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\helpers\Url;
use backend\models\Cobros;

/**
 * ProductoController implements the CRUD actions for Producto model.
 */
class AccountController extends Controller {

	/**
	 *
	 * @inheritdoc
	 */
	public $layout = "/account_col2";
	// global $user;
	public $user;
	public function behaviors() {
		if (isset ( Yii::$app->user->identity->id )) {
			$this->user = $this->findModel ( Yii::$app->user->identity->id );
			if (! isset ( $this->user )) {
				return redirect ( [ 
					'/site/index'
				] );
			}
		}
		return [ 
			'verbs' => [ 
				'class' => VerbFilter::className (),
				'actions' => [ 
					'delete' => [ 
						'POST'
					]
				]
			],
			'access' => [ 
				'class' => \yii\filters\AccessControl::className (),
				// 'only' => ['index', 'create'],
				'rules' => [ 
					[ 
						'allow' => true, // todos los usuarios
						'actions' => [ 
							'register',
							'error',
							'login-key',
							'activate'
						]
					],
					[ 
						'allow' => true,
						// 'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
						'roles' => [ 
							'@'
						],
						'matchCallback' => function ($rule, $action) {
							return \backend\modules\user\models\Typeuser::getAccessPermission ( $this->module->id, $this->id, $action->id );
						}
					]
				]
			]
		];
	}
	public function actionIndex() {
		$user = $this->user;

		//print md5 ( $user->password );
		/*
		 * $token=$user->encrypt();
		 * $consulta=file_get_contents($url."action=consultacliente&key=".$user->auth_key."&token=".$token);
		 * $consulta=json_decode($consulta);
		 * print_r($consulta);
		 */
		// print "".$url."action=consultacliente&key=".$user->auth_key."&token=".$token;

		return $this->render ( 'index', [ 
			'user' => $this->user
		] );
	}
	public function actionPerfil() {
		$model = $this->findModel ( Yii::$app->user->identity->id );
		$person = \backend\modules\user\models\Personas::findOne ( $model->persona_id );
		if ($person->load ( Yii::$app->request->post () )) {
			if ($person->save ()) {
				Yii::$app->session->setFlash ( 'success', 'Sus datos han sido actualizados correctamente.' );
				return $this->redirect ( [ 
					'perfil'
				] );
			}
			//print_r($model->getErrors());
		}
		// print "--->".$model->tipo_user;
		if ($model->tipo_user == 4)
			$view = "perfil_fam";
		else
			$view = "perfil";
		return $this->render ( $view, [ 
			'model' => $person
		] );
		// \Yii::$app->end();
	}
	public function actionChangePassword() {
		$id = Yii::$app->user->identity->id;
		$model = \backend\modules\user\models\User::findOne($id);
		if ($model->load ( Yii::$app->request->post () )) {
			//
			$model->scenario="resetPassword";
			//$user->setPassword($this->password);
			$password = $model->contrasena1;
			$salt = substr ( base64_encode ( openssl_random_pseudo_bytes ( '30' ) ), 0, 22 );
			$salt = strtr ( $salt, array (
				'+' => '.'
			) );
			$hash = crypt ( $password, '$2y$10$' . $salt );
			$model->removePasswordResetToken();
			$model->password = $hash;
			//print $salt." +++ ".$model->auth_key." ";
			$model->beforePassword = crypt ( $model->beforePassword, '$2y$10$' . $model->auth_key );
			$model->auth_key = $salt;
			//$user->username = $this->username;
			//$user->contrasena1 = $this->password;
			//$user->contrasena2 = $this->password;
			$model->status = 1;
			//Yii::$app->session->setFlash ( 'success', 'Nueva contraseña guardado.' );
			if($model->save()){
				return $this->redirect ( [
					"perfil"
				] );
			}
			
		}
		
		$model->beforePassword = '';
		// $model->username = $userName;
		return $this->render ( 'change-password', [ 
			'model' => $model,
		] );
		// \Yii::$app->end();
	}
	
	public function actionActivate() {
		if (!Yii::$app->user->isGuest) {
			return $this->redirect(['/site/page', 'url'=>'productos']);
		}
		
		try {
			if(!isset(Yii::$app->session["user_key"]))
				return $this->redirect(['/site/page', 'url'=>'productos']);
			//$model = \frontend\models\ActivateUserForm::getFindUser();
			$model = new \frontend\models\ActivateUserForm ();
			//print_r($model); exit();
		} catch ( \yii\base\InvalidParamException $e ) {
			throw new \yii\web\BadRequestHttpException ( $e->getMessage () );
		}
		
		if ($model->load ( Yii::$app->request->post () ) && $model->validate () && $model->ActivateUser ()) {
			$confirm = '<h4>FELICIDADES!!!</h4>
			<p>Querido cliente, tu cuenta ha sido activada correctamente.</p>
			<p>Favor le solicitamos ingresar con los datos de acceso completados  y comenzar a disfrutar de la experiencia de nuestra plataforma de ventas / cobranzas.</p>
			<p>Atte.<br/>
			Equipo GRUPO ALCOS S.A.</p>';
			Yii::$app->session->setFlash ( 'success', $confirm );
			return $this->redirect ( [
				"/account/index"
			] );
		}
		$this->layout = "/webmain";
		return $this->render ( '../site/activateKey', [
				'model' => $model
		] );

		/*$this->layout = "/webmain";
		$user_id = Yii::$app->session ['user_id'];
		$model = \backend\modules\user\models\User::findOne ( $user_id );
		$model->scenario = 'resetPassword';
		if ($model->load ( Yii::$app->request->post () )) {
			$model->status = 1;
			$model->updated_at = date ( 'Y-m-d H:i:s' );
			$salt = substr ( base64_encode ( openssl_random_pseudo_bytes ( '30' ) ), 0, 22 );
			$salt = strtr ( $salt, array ( '+' => '.' ) );
			$hash = crypt ( $model->contrasena1, '$2y$10$' . $salt );
			$model->auth_key = $salt;
			$model->password = $hash;
			$model->password_reset_token = null;
			$password = $model->contrasena1;
			if ($model->save ()) {
				$login = new LoginForm ();
				$login->username = $model->username;
				$login->password = $password;
				if ($login->login ()) {
					$token = md5 ( Yii::$app->user->identity->password );
					$data = [
						'codClient' => $model->otros,
						'username' => $model->username,
						'token' => $token
					];
					\backend\models\ApiRest::sendPost ( 'site/login', $data );
					//return $this->goHome ();
					return $this->redirect(["/account/index"]);
				}
				// print_r($model->getErrors());
			}
		}

		return $this->render ( 'activate', [ 
			'model' => $model
		] );*/
	}
	public function actionLoginKey() {
		$this->layout = "/webmain";
		$error = null;
		if (isset ( $_POST ["clienteCode"] ) && isset ( $_POST ["key_secret"] )) {
			// print $_POST["key_name"];
			$user = \common\models\User::findOne(['otros' => $_POST ["clienteCode"], 'auth_key'=>$_POST ["key_secret"]]);
			//$valid = $login->mylogin ( $_POST ["clienteCode"], $_POST ["key_secret"] );
			// print_r($valid); print $valid->idu; exit();
			if ($user) {
				Yii::$app->session ['user_key'] = ['clienteCode' => $_POST ["clienteCode"], 'key_secret'=>$_POST ["key_secret"]];
				// return $this->redirect(["account/activate", 'user_id' => $valid->idu]);
				return $this->redirect ( [ 
					"account/activate"
				] );
			} else
				$error = "Datos introducidos son incorrectos";
		}	
		return $this->render ( "login_key", [ 
			"error" => $error
		] );
	}
	public function actionCheckout() {
		if(!isset(Yii::$app->session ["cart"]) && !is_array(Yii::$app->session ["cart"])){
			return $this->redirect(["/site/page", "url"=>"productos"]);
		}
		
		$pedido = new \backend\models\Pedido ();
		$pedido->fecha_pedido = Date ( "Y-m-d H:i:s" );
		$pedido->para_fecha = Date ( "Y-m-d" );
		$pedido->medio = 0;
		$cartList = Yii::$app->session ["cart"];
		
		$promo = Yii::$app->session ["promoData"];
		
		//print json_encode($cartList); exit();
		/*if(isset($_POST['promoData']) && strlen($_POST['promoData'])>2){
			//print $_POST['promoData'].""; exit();
			$promo = $_POST['promoData'];
		}*/
		//$cantProds='';
		if(isset($_POST['cantProds'])){
			//$promo["content"]["listProductos"] = $_POST['cantProds'];
			foreach ($promo as $key=>$prm) {
				if(isset($prm["content"]["listProductos"]))
					$promo[$key]["content"]["listProductos"] = $_POST['cantProds'];
					//$promo[$key]["content"]["code"] = $pedido->genCode();
			}
		}
		Yii::$app->session ["promoData"] = $promo;
		//print_r ( $promo );
		//exit ();
		$total = array_sum ( array_column ( $cartList, 'subtotal' ) );
		// print_r(array_column($cartList, 'subtotal')); exit();
		$producto = new \backend\models\Producto ();
		if ($pedido->load ( Yii::$app->request->post () )) {
			$metodoPago = $_POST["metodoPago"];
			//print $metodoPago; exit();
			$message = 'Su pedido provisional se ha enviado ';
			
			$pedido->codigo = $pedido->getAliasId();
			$pedido->estado = 0;
			$pedido->usuario_id = $this->user->idu;
			if(count($promo)>0){
				//$pedido->promocion_id = $promo["id"];
				
				foreach ($promo as $key=>$prm) {
					if(isset($prm["content"]["code"]))
						$promo[$key]["content"]["code"] = $pedido->genCode();
				}
				
				$pedido->detallepromocion = json_encode($promo);
				$pedido->entregadoPromo = 0;
				
			}
			/*print '<pre>';
			print_r($cartList); exit();
			print '</pre>';*/
			$data = [
				'codClient' => $this->user->otros,
				'total' => $total
			];
			$token = md5 ( $this->user->password );
			$response = \backend\models\ApiRest::sendPost ( 'service/validatecart', $data, $token );
			if(isset($response["response"]) && $response["response"]===true){
				//$pedido->estado = 1;
				$pedido->estado = 0;
			}
			//print_r ( $response );
			//exit ();
			if ($pedido->save ()) {
				$cart = Yii::$app->session ["cart"];
				foreach ( $cartList as $key => $cart ) {
					$carro = new \backend\models\Carro ();
					$carro->pedido_id = $pedido->id;
					$carro->producto_id = $key;
					$carro->cantidad = $cart ['q'];
					$carro->precio = $cart ['price'];
					if(isset($cart["dsc"]))
						$carro->dsc = $cart["dsc"];
					$carro->save ();
				}
				
				Yii::$app->session ["cart"] = null;
				unset(Yii::$app->session ["cart"]);
				
				$validate = false;
				$listSt = array_column($cartList, "subtotal");
				$total = array_sum($listSt);
				
				$pg = new \backend\models\Pago;
				$monto = $pedido->getTotalPago($pedido->id);
				//$glosa = "Compra de ".$pedido->getNroItem($pedido->id)." productos";
				$glosa = "Web - ".$this->user->otros." ".$this->user->persona->razon_social;
				if($metodoPago==1){
					//Yii::$app->session ["message"] = $message;
					$response = $pg->pagoSip(1, $pedido->id, $monto, $glosa);
					$response["metodo"] = $metodoPago;
					if(isset($response["code"]) && $response["code"]==0000)
						$this->redirect(["/account/pagarpedido", "id"=>$pedido->id]);
					else{
						Yii::$app->session->setFlash ( 'warning', $response["msg"] );
						return $this->redirect(["detallepedido", "id"=>$pedido->id]);
					}
					//return $this->redirect(["pagarpedido", "id"=>$pedido->id]);
				}
				elseif ($metodoPago==2){
					//Yii::$app->session ["message"] = '<';
					$response = $pg->pagoKhipu(1, $pedido->id, $monto, $glosa, $pedido->user->persona);
					$response["metodo"] = $metodoPago;
					return $this->redirect($response["payment_url"]);
				}
				/*$data = [
					'codClient' => $this->user->otros,
					'total' => $total
				];
				if(isset($response["response"]) && $response["response"]===true){
					$data = [
						'codClient' => $this->user->otros,
						'cart' => json_encode ( $cartList ),
						'desc' => $desc
					];
					$token = md5 ( $this->user->password );
					$response = null;
					$response = \backend\models\ApiRest::sendPost ( 'service/cartbuy', $data, $token );
					
					if(isset($response["code"]) && $response["code"] == 1){
						if(isset($response["response"]["status"]) && $response["response"]["status"]==0 && isset($response["response"]["codews"]))
							$pedido->estado = 1;
							$pedido->codigo_transac = $response["response"]["codews"];
							$pedido->save();
							$message = 'Su pedido se ha enviado correctamente puede proceder con el pago';
					}
				}*/				
			}
		}
		$validate = false;
		if(isset($_POST["aceptSend"]))
			$validate = true;
		// print_r($pedido->getErrors());
		return $this->render ( "checkout", [ 
			"cart" => $cartList,
			'producto' => $producto,
			'pedido' => $pedido,
			//'promo'=>$promo,
			//'cantProds'=>$cantProds,
			'validate' => $validate
		] );
	}
	public function actionCart() {
		$user = Yii::$app->controller->user;
		$cartlist = [ ];
		$promoData = [ ];

		$session = Yii::$app->session;
		Yii::$app->controller->enableCsrfValidation = false;
		if (! isset ( $session ["cart"] ))
			$session ["cart"] = [ ];
		$cartlist = $session ["cart"];
		$session["promoData"] = $promoData;

		if (isset ( $_GET ["idpdel"] )) {
			if (isset($cartlist [$_GET ["idpdel"]])) {
				unset ( $cartlist [$_GET ["idpdel"]] );
				$session ["cart"] = $cartlist;
			}
		}
		
		if (isset ( $_GET ["delcart"] )) {
			unset ( $session["cart"] );
			$session ["cart"] = null;
			return $this->redirect(["account/cart"]);
		}

		if (isset ( $_POST ["producto_id"] ) && isset ( $_POST ["cantidad"] )) {
			$pd_id = $_POST ["producto_id"];
			$cant = $_POST ["cantidad"];
			
			$pd = \backend\models\Producto::findOne ( $pd_id );
			$precio = $pd->getPrecio ( $pd_id, $user->tipo_user );
			//$precio = $pd->getPrecio ( $pd_id, 1 );
			$stockCode = \backend\models\Unidadnegocio::getUnidadNegocio ( $user->idu );
			
			$data = [ 
				'qty' => $cant,
				'codeProd' => $pd->codigo,
				'stockId' => $stockCode
			];			
			$token = md5 ( $user->password );
			$response = \backend\models\ApiRest::sendPost ( 'service/checktock', $data, $token );
			//print_r($data); exit();

			$textMsg = '';
			if (isset ( $response ['response'] )) {
				if ($response ['response'] == 1) {
					//$textMsg = 1;
					$cartlist [$pd_id] = [
					    'idp'=>$pd_id,
						'code' => $pd->codigo,
						'name' => $pd->nombre,
						'q' => $cant,
						'price' => $precio,
						'img' => $pd->getImage ( $pd->id ),
						'subtotal' => ($precio * $cant)
					];
					$session ["cart"] = $cartlist;
					$textMsg = count($cartlist);
				} else {
					$textMsg = $response ['response'];
					// print_r($textMsg); exit();
				}
			} else {
				$textMsg = $response ['messagge'];
			}
			
			return $textMsg;
			Yii::$app->end ();
		}
		/*
		 * $cartlist=Yii::$app->session["cart"];
		 * print_r($cartlist);
		 */
		$validate = null;
		if(count($cartlist)>0){
			$listSt = array_column($cartlist, "subtotal");
			$total = array_sum($listSt);
			$data = [
				'codClient' => $user->otros,
				'total' => $total
			];
			$token = md5 ( $user->password );
			$response = \backend\models\ApiRest::sendPost ( 'service/validatecart', $data, $token );
			if(isset($response["response"]) && is_string($response["response"]))
				$validate = $response["response"];
			//print_r($response); exit();
			$pr = new \backend\models\Promocion();
			$promoApp = $pr->validatePromo($cartlist);
			$promoData = $promoApp["promo"];
			$cartlist = $promoApp["cart"];
			Yii::$app->session["promoData"] = $promoData;
			Yii::$app->session ["cart"] = $cartlist;
			//print_r($promoData); exit();
		}
		
		$sql = "SELECT id FROM alcos_pedido WHERE usuario_id=:idu AND estado=0";
		$pend = Yii::$app->db->createCommand($sql, [":idu"=>$user->idu])->queryScalar();
		
		return $this->render ( "cart", [ 
			"cartlist" => $cartlist,
			"validate" => $validate,
			"promoData" => $promoData,
			"pend"=>$pend
		] );
	}
	public function actionPedidos() {
		$user = $this->user;
		$searchModel = new \backend\models\search\PedidoSearch ();
		$dataProvider = $searchModel->search ( Yii::$app->request->queryParams );
		$dataProvider->query->andWhere ( [ 
			'alcos_pedido.usuario_id' => $user->idu
		] );
		return $this->render ( 'pedidos', [ 
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider
		] );
	}

	public function actionAlcocash() {
		$user = $this->user;
		$searchModel = new \backend\models\search\PedidoSearch ();
		$dataProvider = $searchModel->search ( Yii::$app->request->queryParams );
		$dataProvider->query->andWhere ( [ 
			'alcos_pedido.usuario_id' => $user->idu,
		] );
		$dataProvider->query->andWhere(['<','alcos_pedido.id', 1]);
		return $this->render ( 'alcocash', [ 
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider
		] );
	}
	
	public function actionDetallepedido($id) {
		$user = $this->user;

		/*$token = md5 ( $user->password );
		$response = \backend\models\ApiRest::sendPost ( 'service/infoclient/' . $user->otros, $token );
		$info = $response ['response'];*/

		$model = \backend\models\Pedido::findOne ( ['id'=>$id, 'usuario_id'=>$user->idu] );
		if($model===null)
			throw new NotFoundHttpException ( 'No existe contenido.' );
		$cartList = \backend\models\Carro::find()->select("*, (cantidad*precio) AS subtotal, dsc")->andWhere(['pedido_id'=>$id])->asArray()->all();
		
		return $this->render ( 'detallepedido', [ 
			'model' => $model,
			'cartList' => $cartList
		] );
	}
	
	public function actionPagos() {
		$user = $this->user;
		$searchModel = new \backend\models\search\CobrosSeach();
		$dataProvider = $searchModel->search ( Yii::$app->request->queryParams );
		$dataProvider->query->andWhere ( [
			'user_id' => $user->idu
		] );
		return $this->render ( 'pagos', [
				'searchModel' => $searchModel,
				'dataProvider' => $dataProvider
		] );
	}
	
	public function actionDetallepago($id) {
		/*$email = ['dchavez@3-team.com', 'david91chm@gmail.com'];
		Yii::$app->mailer->compose()
		->setTo($email)
		->setFrom(['pago@grupoalcos.com' => 'Pago - Grupo Alcos'])
		//->setReplyTo([$this->email => $this->name])
		->setSubject("Pagos por compra de 5 productos")
		->setTextBody("Se ha realzado el pago satisfactoriamente")
		->send();*/
		$user = $this->user;
		
		$model = \backend\models\search\CobrosSeach::findOne ( ['id'=>$id, 'user_id' => $user->idu] );
		$cartList = \backend\models\CobrosItem::find()->andWhere(['cobros_id'=>$id])->all();
		
		return $this->render ( 'detallepago', [
			'model' => $model,
			'cartList' => $cartList
		] );
	}
	
	public function actionPrintpay($id) {
		$user = $this->user;
		
		$model = \backend\models\Cobros::findOne ( ['id'=>$id, 'user_id' => $user->idu] );
		if($model===null)
			throw new NotFoundHttpException ( 'No existe contenido.' );
		$cartList = \backend\models\CobrosItem::find()->andWhere(['cobros_id'=>$id])->all();
		$un = $user->getUnidadNeg($user->idu);
		$nameUn = 'SUCURSAL CENTRAL';
		$phone = '-';
		$address = '-';
		if($un){
			$nameUn = $un[0]["name"];
			$phone = $un[0]["phone"];
			$address = $un[0]["address"];
		}
		$content = $this->renderPartial( 'printpay', [
			'model' => $model, 'cartlist'=>$cartList
		] );
		//$filePdf = 'media/active_user/Activacion-Usuarios.pdf';
		$mpdf = new \Mpdf\Mpdf ();
		$mpdf->SetHeader ( '<img src="' . Yii::$app->urlManagerFrontend->BaseUrl . '/images/alcos.png" width="60"/>|GRUPO ALCOS S.A.<br/>'.$nameUn.'<br/>Dirección:'.$address.'<br/>Telf.:'.$phone.'<br/>info@grupoalcos.com|{PAGENO}' );
		$mpdf->SetFooter ( 'Conectica' );
		$mpdf->WriteHTML ( $content );
		$mpdf->title = 'Alcos ';
		$mpdf->subject = 'PDF Document Subject';
		$mpdf->keywords = 'David, Yii2, export, vista, pdf';
		$mpdf->forcePortraitHeaders = true;
		$mpdf->defaultheaderfontsize = 10;
		$mpdf->defaultheaderfontstyle = 'B';
		$mpdf->defaultheaderline = 0;
		$mpdf->defaultfooterfontsize = 10;
		$mpdf->defaultfooterfontstyle = 'BI';
		$mpdf->defaultfooterline = 0;
		$mpdf->Output($model->codigoTransac.".pdf", 'I'); //I D F S
	}
	
	public function actionPagarpedido($id, $msg = null, $v=null) {
		$user = $this->user;
		
		$model = \backend\models\Pedido::findOne ( ['id'=>$id,  'usuario_id'=>$user->idu]);
		$pago = \backend\models\Pago::findOne(["razonPago_id"=>$model->id, "razonPago"=>1]);
		if ($pago === null) {
			return $this->redirect(["/account/detallepedido", "id"=>$model->id]);
		}
		if($pago->estado==1){
			if($v)
				Yii::$app->session->setFlash ( 'success', '<b>¡Muchas gracias por su compra!</b><br>Recibirás tu pedido en 24 hrs, puedes hacer el seguimiento con tu código pedido. <br/>Para ver el detalle de tu pedido presiona el botón: continuar.' );
		}
		else if($pago->estado==0){
			if($v)
				Yii::$app->session->setFlash ( 'warning', 'Aún no se ha procesado el pago QR' );
		}
		//print_r($pago->attributes);
		
		
		if($model===null)
			throw new NotFoundHttpException ( 'No existe contenido.' );
		return $this->render ( 'pagarpedido', [
			'model' => $model,
			'pago'=>$pago,
			'msg' => $msg
		] );
	}
	
	public function actionCheckpay($id, $rnz) {
		//$pago = \backend\models\Pago::getPagoInfo($id, 1);
		//$model = 1;
		$pago =  \backend\models\Pago::findOne(["razonPago_id"=>$id, "razonPago"=>$rnz]);
		if($pago->estado==1){
			//print "si";
			if($pago->metodoPago==1){
				$qrImg = Yii::$app->request->baseUrl."/media/qrPagado.png";
				$desc = "<img src=".$qrImg." alt=".$pago->glosa." />";
			}
			elseif ($pago->metodoPago==2)
				$desc = "<h3><span class=\"glyphicon glyphicon-ok\" style=\"color:#32ae51\"></span> Pagado</h3><p>con: <img src=".Yii::$app->request->baseUrl."/media/pay_khipu_logo.png"." alt=".$pago->glosa." width=\"70\"/></p>";
			if($pago->razonPago==1)
				$dirUrl = Url::to(["/account/detallepedido", "id"=>$pago->razonPago_id]);
			else if($pago->razonPago==2)
				$dirUrl = Url::to(["/account/detallepago", "id"=>$pago->razonPago_id]);
			$a = ["dirUrl"=>$dirUrl, "desc"=>$desc, 'metodo'=>$pago->metodoPago, 'estado'=>$pago->estado];
			return json_encode($a);
			//return '{"dirUrl":"'.$dirUrl.'", "desc":"'.$desc.'"}';
		}
		else{
			
			if($pago->metodoPago==1){
				$response = $pago->pagoSipVerify($pago);
				$response["metodo"]=1;
				return json_encode($response);
			}
			elseif ($pago->metodoPago==2){
				$info = json_decode($pago->atributosPago, TRUE);
				$response = $pago->pagoKhipuVerify($pago->razonPago, $pago->razonPago_id, $info);
				unset($response["app_url"]);
				unset($response["expires_date"]);
				unset($response["payer_name"]);
				unset($response["payer_email"]);
				unset($response["transaction_id"]);
				unset($response["status"]);
				unset($response["payment_id"]);
				$response["metodo"] = 2;
				//print_r($response); exit();
				return json_encode($response);
			}
			return 'Esperando confirmación';
		}
	}
	
	public function actionGenerarpago($id, $mt) {
		$user = $this->user;
		$metodoPago = $mt;
		$model = \backend\models\Pedido::findOne ( $id );
		
		$pg = new \backend\models\Pago;
		//$pago = $pg->findOne(["razonPago_id"=>$model->id, 'razonPago'=>1]);
		//$monto = $model->getTotal($model->id);
		$monto = $model->getTotalPago($model->id);
		//$glosa = "Compra de ".$model->getNroItem($model->id)." productos";
		$glosa = "Web - ".$this->user->otros;
		if($metodoPago==1){
			$response = $pg->pagoSip(1, $model->id, $monto, $glosa);
			$response["metodo"] = $metodoPago;
			if(isset($response["code"]) && $response["code"]==0000)
				$this->redirect(["/account/pagarpedido", "id"=>$model->id]);
			else{
				Yii::$app->session->setFlash ( 'warning', $response["msg"] );
				return $this->redirect(["detallepedido", "id"=>$model->id]);
			}
			//return $this->redirect(["pagarpedido", "id"=>$model->id]);
		}
		elseif ($metodoPago==2){
			$response = $pg->pagoKhipu(1, $model->id, $monto, $glosa, $user->persona);
			$response["metodo"] = $metodoPago;
			return $this->redirect($response["payment_url"]);
		}
		
		//$imageQR = "iVBORw0KGgoAAAANSUhEUgAAAWIAAAFiCAIAAABDPkUtAAAWFklEQVR42u3dfUyV5RvA8Urj/UVREw0rKhN1ama5LNsKtNKMpSQRmzXznza30kb5RzbdEhcYW62sdCyquSmzVm5Yw9JNZwnaKtBkwxUIK2hIOAR5Mex3z/v3Oz+GhS88133fz3O+1x9OznnO4Xm5r89zP9f1nMM1fxMEQQwa17ALCIKACYIgYIIgCJggCAImCIKACYIgYIIgCJggCAImCIIgYIIgCJggCAImCIKACYIgfMzENaZi8N97RSt5ZftiCKvh4QbK7ToPd7uxtxrKAfVwPxsbk7ayDCZgAiZgAiZgAiZgAiZgAiZgAiZgAiZgIohMeFlH9W5Eyq2G3MJytDmyVr5IKkdGjiPDGyZgAiZgAiZgAiZgAiZgAiZgAiZgAiZgIohM2Cqq2xoZvuiSeJhjHrpgqytkbJ09HAzGsgwmYAImYAImYAImYAImYAImYAImYAImYAIm3NhxtiyTG3PG6uRy5Xo3e0ZuHkGYgAmYgAmYgAmYgAmYgAmYgAmYgAmYgAmY8MMGOHKEbO0rW7vOzQz0cDVsDWCYgAmYgAmYgAmYgAmYgAmYgAmYgAmYgAmYMMWErbK5Ix0WDweosZSTyzFjr/Vwe4056GaWwQRMwARMwARMwARMwARMwARMwARMwARMBJEJuTCWzDzLs44/ayzLYIJneRYmYIJneRYmYIJneRYmYIKBwrM8GwgmfBHGKv/misymwPVwE+TaQLbON7Z2jitpBRMwARMwARMwARMwARMwARMwARMwARMw4Q8mhpJjHtZgHWm4yBWZPVwNW7vOw4T00H25RoCcR3IHFCZgAiZgAiZgAiZgAiZgAiZgAiZgAiZgIohMeIiIh88aGyiOpLqxYeRI2thqTziipLGGGkzABEzABEzABEzABEzABEzABEzABEzARCCYEKyjumGKsREp55HcUbC1Y+U2UI5jN11woiEKEzABEzABEzABEzABEzABEzABEzABEzBhlAljjQBHTDH2VsbSxhYEvujsuLlFtvogMAETMAETMAETMAETMAETMAETMAETMAET/mTC2G41lhi2TJHLXludDrnxKueC3AbKdWfMNYlgAiZgAiZgAiZgAiZgAiZgAiZgAiZgAib8wYQj49VYbd9YFsk5aEtYN/s+bjbjbCECEzABEzABEzABEzABEzABEzABEzABEzARRCaMjWZHegq2xo0j4hhrXsgdULlmnK3GlrU9CRMwARMwARMwARMwARMwARMwARMwARMw4Usm5LZWrtjriyq6rW6FraHvx2S29YuMiQMTMAETMAETMAETMAETMAETMAETMAETMBEIJmzdr2qr02GrEWCMGEcWlnPBkQ6ardbVkNYZJmACJmACJmACJmACJmACJmACJmACJmDCl0zI1eeNtSc8/L1ymyA3buTeysMtcqR5IXcmc6SFBBMwARMwARMwARMwARMwARMwARMwARMwEUQmbCWzsXq1rYWN1faN9X2MHSO5HetIg8lWswYmYAImYAImYAImYAImYAImYAImYAImYMKfTNiqVxvLXmP9CFvdCkdkN9ZSMdb3sbXOgocMJmACJmACJmACJmACJmACJmACJmACJmAigEzINU0cabjIDSNjBXm504CtXecIBHJj0tp+hgmYgAmYgAmYgAmYgAmYgAmYgAmYgAmY8CUTbjYR5JLKloPGhoKxVo6bx8hWj8zW2RcmYAImYAImYAImYAImYAImYAImYAImYCKITMjVjT1Uw9jhdEQrud1uKwONDQYPc0yONrktggmYgAmYgAmYgAmYgAmYgAmYgAmYgAmYCCITculqrD4vVxl2ZOjbwtqRPpet4+vhiDW2+TABEzABEzABEzABEzABEzABEzABEzABE2HPhFy6yrUnPNxeuX6Erc6OLxaWa178LRZuugATMAETMAETMAETMAETMAETMAETMAETMBFEJuQaELb2slwPRQ4CWwDJHSM5jgNwuM1ZBhMwARMwARMwMdhrJabKMAETMBEQJuSuqGECJmACJgb+apiACe8vdG0de2PnTzcH6CWjr6+vu7u7t7fXZLneF5QHoKE2pNM8TMCEivPnz7e2tu7du3fr1q3bt28/cuRIT08PTMAETMDE/6O9vV0Bcdddd0VERMTHxy9YsKCysrKzsxMmYAImYOK/oVC47bbbhg8ffu2116ofIyMj09PTKyoqPClVwARMwITvmeju7t62bVtsbOx1112nH1H/SUhIKCoqUlciV7FdMBG+TDiSzB7uKWNdErmxftXdh/7R0tKyYcMGNZVQOujXqjnFsGHDVqxYceLECbukupmfjlSdzSUdTASSiSt6VW1trRJBuaB06M9Ebm7u8ePHYQImYCJ8mTh//ry63GhqaiopKUlLS+vPhJpWqB/nz59fWlqqpPjzzz97e3vV8jABEzARECYuuVhHR0d9fX1lZeVHH320du3auXPnxsfHKxoGMDF27NjZs2fn5OQUFhZ+/vnnv/zyi3ohTMAETASfCTWD2Ldv35o1a9LT02NiYpQIw4cPH3YhBlx0qLjuQqj/pKSkrF69Wr3wcm6+ggmYkC28XePMzbxySsoNsku+vLm5ecuWLTNnzlTTB12z1Ar8IxPXX3+9flAvExcXd/fdd2/fvv306dMe9keNQWCtTWCqpQITMDFUJvr6+hobG1euXHnHHXdERERoIBQESUlJM2bMmDZtmnpwABNTp06dM2eOWj4yMlLPLKKiou68885169aptxq8VAETMAETjjIxiBEnT5584403xo4dq2cHaioxevTop59+esOGDbt373777bfV/GJAbWLjxo0HDhxQ04fly5enpaWFph4Kjk2bNl1yTgETMAETfmKis7OzuLh4woQJ+kfFwe23375169aenp5z586peUF5efmIESP6zyYUImVlZXr5v/76a+/evcnJyfrGCvXsjTfe+PXXXw9ep4AJmIAJPzHR1NT04osvqmuHay/EE088cfDgwY6ODjXL0NcO3377bUpKSv/ZhJoyfPPNN6Eri66uri+++GL+/Pm6IaLeavXq1TU1NTABE4Yq0nLDSK64LUeqh6sRip9//jknJ0fXFyIiIgoLC1Xa91/g8OHDqamp+mZtfVUye/ZsRcmANmpJSYmaZeirj4ULF+7Zs8d88cWrHetIB01OHC/HM0yECRPZ2dmaiYSEhB07dgxYoKqqKi0tTX/u6+8Ln+mYN2/ekSNHBix26tSpzMxMdXmSlJSUm5u7f/9+mIAJmAgIE83NzS+88IJmQl0vvPfee/pyI3RNoS4fpk+fHlpeeZGVlXX06NGL3+r48eNfffVVeXm5eonE3VYwARMwYYeJ9vb2/Pz8xMREfUGxdOnSioqK/l8nUVdXp64yQrMJ9Z/nnnvuHz/3pWQZQAxMwARMBIGJ3t7esrIyNV/QZYXY2Nhp06a9+eaboVZFY2Pj/fff35+Jl156ST0oMRhgIshM2OpHONKt8CRd5SC4nOuOd999Nzk5OXQLdlxcXHZ2dmlp6ZkzZ/74449ly5aFeqLqqYKCAvWg4+cMYxlorFvhSEMNJsKUCXWNcPr06fXr10+cOFFLoW/HHjly5COPPJKXl5eRkaF00OuQlJS0efPmlpYWmIAJmAgjJrQUtbW1+fn5aWlp+jMd+kNfMTEx48ePHzVqlPpRr4OadJSUlFzRV1fBBEzARBCY0NHT03Pw4MGNGzc+/PDD0dHR/T8/rkP9qBBZvHixuu4oLy9vaGiACZiAifBiQkvR1NRUWVlZVFSUnZ198803R0VF9cdCTTESExPV4/fcc8/ChQvVYvv27Ttz5kxfXx9MwIRU2No8W+9shZgrfSuV821tbT/++OP69evVzOLWW2+NjY0NNTt0v0N/VPSmm25atGjRrl27Ghsbr7QbarHxYewI2rLsb1MBE+HLRP+aRVdXl5ovZGRkRERE9H9K32ehP1GqrkTS09Orq6thAiZgIuyY0HHs2LHMzMzIyMiYmJjp06er+cWUKVP0HVkaC/2venDLli2X/5d+YAImYCI4TNTU1CxZsiQqKmrMmDFr1qxpbW1taGjYv39/YWHhrFmzRowYoXuoaloxceLETZs2tbe3wwRMwER4MVFXV7ds2bK4uLgbbrjh1Vdf1X9D9K8LsXPnzpycHDWz0D1UtcwDDzxQVVXlSUUTJsKICUfuorW1GrZGpIer0djYuGLFioSEhJSUlIKCgv7VB8VBfX39unXrJk+erH+RWuyDDz5oa2tzOeV80V+T2zlevhYmYELH77///vzzz6uLiwkTJhQVFQ14Vs0plBSrVq3SRQo1p1i5cuWxY8dgAiZgIiBMhHoTg3QoWltb8/LyxowZM3Xq1OLi4osXUHMK9bj+zn4VTz311KFDh2ACJmAiIEx0d3fv2LFj1qxZagpQW1v7b8vk5+ePGzduzpw5paWl/7jMzp079cfDVCxduvS7776DCZiAiYAw8cMPPzz++OP6725kZWWdOnXqHxd7//33J02a9NBDD+3ateviycjZs2cLCwv19/SryM3NvfjrrWACJvzX6fAw5Ry5P/fqhu+ePXvuvfde3acYP378hx9++Ntvv+leRv84cODAqlWrXn/99erq6gFMdHV1VVZWPvnkk/pDH0qcV1555ddff/U8Txw5SXi4knLj2Zx0MBEOTNTU1CxfvjwuLk6lt5Ji5syZ6vri0KFD586dG1CnbGtr6+joGFDCUI8oI5599tnQn/lITk5WVzFX9yV3MAETMOEiE2ouUFZW9uCDD0ZHRysmFBYJCQlz585VqX7xV1SF6p19fX3KkYaGhoKCAnUlov9WmLpsGTlyZHZ2dn19/WXesg0TMAETPmBCJXxLS8vu3btVtisgQn8TdMaMGUuWLHnnnXfUVYm60Dhx4sTJkyfr6uqOHj2qHvnkk09efvnlBQsWpKam6m+sUVOJmJiYjIyML7/88uJrFpiACZjwNxP6zK+mBq+99lqoqRkKNb8YPXr0LbfckpaWNmnSJHVx0f+PDOtvu9I/ZmVlDahcwARMXOUqGts8uQaELZ7kBmioAPHZZ5899thj48aN06WKAV9L0z9CHw9VS44aNeqZZ55pbm6+0k+I2mpO+bHxYf2MAhMw8d9Q1wvq+uLjjz9WVxyTJ0+OiIj4t3dQQCQlJU2ZMkVdemzevLm2tvb8/wImYAImgsxEqK5ZVVVVXFz86KOPqpmCvhtiwCTivvvuy8vL27ZtW0VFxdmzZy95KydMwARMBIqJUF9DEbBo0aL+X4qpSxKpqamffvrp4NMHz/MTJmACJpxjQoWaJqgLkOjo6BATyoj4+Pi33npr8M+ASuQnTASZCVsZOJSB4mGqG3t2iAv/24Siurp63rx5iYmJuq+h/9LPTz/9JHFAjZ0VjDUgHGn0CHYqYSKsmPi3JTs7Ow8fPlxQULB48eLMzMy1a9d+//33l3mTJUzABEwEkwlvxxZMwARMBJkJiRIJTMAETMAETMCE7VmorSPkiDi2stdWuV5ubzjikYfnDFtHHyZgAiZgAiZgAiZgAiZgAiZgAiZgAiZgIvyYMNbpsFUJlxtVgkPBlCnG2gSOOCi3+XLEwARMwARMwARMwARMwARMwARMwARMwARM+JMJY8VtOSY8NEXuWbm9YUx2W7vdGJqO9G7MnZthAiZgAiZgAiZgAiZgAiZgAiZgAiZgAib8wYTcxhs7frakM1Ynd2TnOOK+re6bI80amIAJmIAJmIAJmIAJmIAJmIAJmIAJmICJsGfCEUQcqYTbSvWhrJUjpX653e7mOnvYQoIJmIAJmIAJmIAJmIAJmIAJmIAJmIAJmIAJsZWwNV5tHU65loojmS+XkH48DRgbSHInCZiACZiACZiACZiACZiACZiACZiACZiACX8yYatAbWxUyWWgXAvJw6MgJ7uHaSOX+bZaDMbGJEzABEzABEzABEzABEzABEzABEzABEzARBgw4UjIlaCNjQxjrRxjjQBHOixujklju05wA2ECJmACJmACJmACJmACJmACJmACJmACJoLAhJv3MhurSBs72I60Y4zdUi13z7jcCcbW0ZdTAyZgAiZgAiZgAiZgAiZgAiZgAiZgAiZgIhBMyNXYPRyRgvtRTDpjLNpquMiluq3+i7HVMDdUYAImYAImYAImYAImYAImYAImYAImYAIm/MGEXH4ay15jr3WzlyGX6saOgjF/fdG8MHcUYAImYAImYAImYAImYAImYAImYAImYAImfMmErSaCrRFpCwJHGgFyIXe4bY1YOZ6snTJhAiZgAiZgAiZgAiZgAiZgAiZgAiZgAiZ8yYSxHWcrXR0pqssNfVuZb2sgyXUrbJ0VzBEDEzABEzABEzABEzABEzABEzABEzABEzDhDyY8HK9yo8oXC8u1J2ytlRz0xlh0xFC5vWGo0wETMAETMAETMAETMAETMAETMAETMAETMGGTCblat7FOh61nbXUrfLH5cr0ML0v9YkzIqQETMAETMAETMAETMAETMAETMAETMAETMBF+TMjV2OX6IEPaNW4UmT1cZ2PiyI0NW6cQW7kt16yBCZiACZiACZiACZiACZiACZiACZiACZgIIhNyq+hIud6P8Hk4QN18Z2MNCLmWiocjFiZgAiZgAiZgAiZgAiZgAiZgAiZgAiZgAiZMVdGNeeTIAPVFD0WuHePmCcZY9hpLdcFWDkzABEzABEzABEzABEzABEzABEzABEzAhD+YcCS35UazsQyUA3dIQ0EsbeSENbaf3ewZwQRMwARMwARMwARMwARMwARMwARMwARMwIR3jQBj4si5YGzzbQ1fY50sW2cjY5QbywVzKQkTMAETMAETMAETMAETMAETMAETMAETMOEPJuQOmCNvZayabWzzbREzlA20haaxE4wjwwwmYAImYAImYAImYAImYAImYAImYAImYCIMmDAWAQDIWFFdLj89rLE70p2ROws60jTxcm/ABEzABEzABEzABEzABEzABEzABEzABEz4gwlHjq6tkruxlTRW6perkxtr1hhLV1ttEbnBDxMwARMwARMwARMwARMwARMwARMwARMwEQZM2Opl+LFb4QtDjdXYjRlqq7VhrN9k7rUwARMwARMwARMwARMwARMwARMwARMwARNBYMJWjd1Y7dcXdXI3LTN2UHzRFHNzt8METMAETMAETMAETMAETMAETMAETMAETMCEqXSVaxPItRiMDRRjOtsaG3L9NblmjbGjMKR9BRMwARMwARMwARMwARMwARMwARMwARMwAROGktlYP8KRASrHhLGwtRpyZyNj4tDpgAmYgAmYgAmYgAmYgAmYgAmYgAmYgAmYcCNtfJH5HrYJjDVrbOlsq+9j6xzp4eGWO2QwARMwARMwARMwARMwARMwARMwARMwARP+ZMLW0XWzBC2X6nJqOHJAbR0FR9bZ2GuHRDlMwARMwARMwARMwARMwARMwARMwARMwIQ/mCAIIjwDJgiCgAmCIGCCIAiYIAgCJgiCgAmCIGCCIAiYIAgCJgiCIGCCIAiYIAgCJgiCgAmCIGCCIAi/xX8AWqJNubykpisAAAAASUVORK5CYII=";
		//print $imageQR;		
		exit();
	}	
	
	public function actionCreditodisp() {
		$user = $this->user;
		$data = array (
			'name' => 'David',
			'phone' => '66587'
		);
		$token = md5 ( $user->password );
		$infoclient = \backend\models\ApiRest::data ('service/infoclient', $data,  $token );

		return $this->render ( 'creditodisp', [ 
			'infoclient' => $infoclient
		] );
	}
	public function actionSaldodeudor() {
		
		$token = md5 ( $this->user->password );
		$data = [
			'codClient' => $this->user->otros
		];
		//print_r($data); exit();
		$saldodeudor = \backend\models\ApiRest::sendPost ( 'service/saldodeudor', $data, $token );
		//$dateval = \backend\models\ApiRest::sendPost ( 'service/date', $token );
		$sql = "SELECT id FROM alcos_cobros WHERE user_id=:idu AND estado= 0";
		$pend = Yii::$app->db->createCommand($sql, [":idu"=>$this->user->idu])->queryScalar();
		
		$cobro = Cobros::findOne(["estado"=>0, "user_id"=>$this->user->idu]);
		$pago = \backend\models\Pago::findOne(["razonPago"=>2, "razonPago_id"=>isset($cobro->id)?$cobro->id:null]);
		//print_r($saldodeudor ['response']); exit();
		return $this->render ( 'saldodeudor', [ 
			'saldodeudor' => $saldodeudor ['response'],
			'pend'=>$pend,
			'cobro'=>$cobro,
			'pago'=>$pago
		]);
	}
	
	public function actionPagar($id = null, $msg = null, $v = null) {
		$user = User::findOne(Yii::$app->user->identity->id);
		// https://herramientas-online.com/generador-tarjeta-credito-cvv.php
		//https://www.vccgenerator.com/es/validador-de-tarjeta-de-credito.php
		$pg = new \backend\models\Pago();
		$payItem = [];
		if(isset($_POST["payItem"]) && $id===null){
			$metodoPago = null;
			if (isset($_POST["metodoPago"])) {
				$metodoPago = $_POST["metodoPago"];
			}
			$model = new \backend\models\Cobros();
			$model->fechaPago = date("Y-m-d H:i:s");
			$model->estado = 0;
			$model->user_id = $this->user->idu;
			$payItem = $_POST["payItem"];
			$sumTotal = $_POST["Total"];
			$sumTotal = str_replace(".", "", $sumTotal);
			$sumTotal = str_replace(",", ".", $sumTotal);
			/*print '<pre>';
			print_r($payItem);
			print is_numeric($sumTotal)?'Si':'No';
			print_r($sumTotal); exit();*/
			//$cobroItem = new \backend\models\CobrosItem;
			if($model->save()){
				foreach ($payItem as $key => $val) {
					$fr = \DateTime::createFromFormat('d/m/Y', $val["freg"]);
					$fv = \DateTime::createFromFormat('d/m/Y', $val["fvto"]);
					$cItm = new \backend\models\CobrosItem;
					$cItm->nroCxC = $val["ncpg"];
					$cItm->fechaReg = $fr->format("Y-m-d");
					$cItm->fechaVto = $fv->format("Y-m-d");
					$cItm->importeTotal = $val["impt"];
					$cItm->saldoImporte = $val["sald"];
					$cItm->nroAutoriz = $val["nord"];
					$cItm->nroFac = $val["nfac"];
					if($sumTotal>0){
						if ($sumTotal>=$val["sald"]) {
							//print "> ".$val["sald"];
							$cItm->monto = $val["sald"];
							$sumTotal = $sumTotal - $val["sald"];
						}
						else {
							//print "< ".$val["sald"];
							$cItm->monto = $sumTotal;
							$sumTotal = $sumTotal - $val["sald"];
						}
						//$cItm->monto = $val["sald"];
						
						$cItm->cobros_id = $model->id;
						$cItm->save();
						$cItm = null;
					}
					
				}
				
				$sql = "SELECT SUM(monto) total, COUNT(*) counts FROM alcos_cobros_item WHERE cobros_id = ".$model->id;
				$payItem = Yii::$app->db->createCommand($sql)->queryOne();	
				$monto = $payItem["total"];
				//$glosa = "Pago de cuentas por cobrar ".$payItem["counts"]." facturas";
				$fac = $model->getNroFacturas();
				$glosa = "C=".$user->otros." F=".str_replace(" ", "", $fac);
				$glosa = substr($glosa, 0, 60);
				//$pg = $pago;
				if($metodoPago==1){
					$response = $pg->pagoSip(2, $model->id, $monto, $glosa);
					$response["metodo"] = $metodoPago;
					if(isset($response["code"]) && $response["code"]==0000)
						$this->redirect(["/account/pagar", "id"=>$model->id]);
					else{
						$model->delete();
						Yii::$app->session->setFlash ( 'warning', $response["msg"] );
						return $this->redirect(["saldodeudor"]);
					}
					
					//return json_encode($response);
				}
				elseif ($metodoPago==2){
					//print_r($user->persona); exit();
					$response = $pg->pagoKhipu(2, $model->id, $monto, $glosa, $user->persona);
					$response["metodo"] = $metodoPago;
					return $this->redirect($response["payment_url"]);
					//return json_encode($response);
				}
				//return $model;
				$this->redirect(["/account/pagar", "id"=>$model->id]);
			}
			$pago = $pg;
		}
		else{
			$model = \backend\models\Cobros::findOne($id);
			if ($model !== null) {
				$pago =  $pg->findOne(["razonPago_id"=>$model->id, "razonPago"=>2]);
				//print_r($pago); exit();
				if($pago!==null){
					if($pago->estado==0){
						if($v)
							Yii::$app->session->setFlash ( 'warning', 'Aún no se ha procesado el pago QR' );
					}
					elseif ($pago->estado==1) {
						if($v)
							Yii::$app->session->setFlash ( 'success', '<b>Muchas gracias por su pago!</b><br>Su pago se ha realizado con éxito, puedes hacer el seguimiento de tu cobranza con el código: [<b>'.$model->codigoTransac.'</b>].' );
						
					}
				}
				
				if($pago===null)
					$pago = $pg;
				$sql = "SELECT * FROM alcos_cobros_item WHERE cobros_id = ".$model->id;
				$payItem = Yii::$app->db->createCommand($sql)->queryAll();
			}
			else{
				throw new NotFoundHttpException ( 'No existe contenido.' );
			}
		}
		
		return $this->render('pagarDeuda', [
			'model' => $model,
			'payItem' => $payItem,
			'msg'=>$msg,
			'pago'=>$pago
		]);
	}
	public function actionPagardeuda($id, $mt) {		
		$user = $this->user;
		$metodoPago = $mt;
		$model = \backend\models\Cobros::findOne($id);
		$sql = "SELECT * FROM alcos_cobros_item WHERE cobros_id = ".$model->id;
		$payItem = Yii::$app->db->createCommand($sql)->queryAll();		
		
		$pg = new \backend\models\Pago;
		
		/*print '<pre>';
		print_r($payItem);
		exit();*/
		$list = array_column($payItem, "monto");
		$monto = array_sum($list);
		//$glosa = "Pago de cuentas por cobrar ".count($payItem)." facturas";
		$glosa = "Código cliente: ".$user->otros." Ctas: ".$model->getNroCtas()." Facturas: ".$model->getNroFacturas();
		
		if($metodoPago==1){
			//print_r($user->persona); exit();
			$response = $pg->pagoSip(2, $model->id, $monto, $glosa);
			$response["metodo"] = $metodoPago;
			if(isset($response["code"]) && $response["code"]==0000)
				$this->redirect(["/account/pagar", "id"=>$model->id]);
			else{
				$model->delete();
				Yii::$app->session->setFlash ( 'warning', $response["msg"] );
				return $this->redirect(["saldodeudor"]);
			}
			return $this->redirect(["pagar", "id"=>$model->id]);
		}
		elseif ($metodoPago==2){
			//print_r($user->persona); exit();
			$response = $pg->pagoKhipu(2, $model->id, $monto, $glosa, $user->persona);
			$response["metodo"] = $metodoPago;
			return $this->redirect($response["payment_url"]);
		}
		
		exit();
	}
	public function actionAnularPago($id) {
		$user = $this->user;
		$model = \backend\models\Cobros::findOne(['id'=>$id, 'user_id'=>$user->idu]);
		$pago = $model->getStatusPay();
		/*print_r($model->attributes);
		print_r($pago->attributes);*/
		if($pago->deletPaySip()){
			$model->delete();
			Yii::$app->session->setFlash ( 'success', 'Se ha eliminado el pago factura(s).' );
			return $this->redirect(["saldodeudor"]);
		}
		return $this->redirect(["pagar", "id"=>$model->id]);
	}
	
	public function actionAnularPedido($id) {
		$user = $this->user;
		$model = \backend\models\Pedido::findOne(['id'=>$id, 'usuario_id'=>$user->idu]);
		$pago = $model->getStatusPay();
		/*print_r($model->attributes);
		 print_r($pago->attributes);*/
		if($pago->deletPaySip()){
			$model->delete();
			Yii::$app->session->setFlash ( 'success', 'Se ha eliminado el pedido.' );
			return $this->redirect(["pedidos"]);
		}
		return $this->redirect(["pagarpedido", "id"=>$model->id]);
	}
	
	protected function findModel($id) {
		if (($model = User::findOne ( $id )) !== null) {
			return $model;
		}

		throw new NotFoundHttpException ( 'No existe contenido.' );
	}
}
