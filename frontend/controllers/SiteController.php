<?php

namespace frontend\controllers;

use common\models\LoginForm;
use frontend\models\ContactForm;
use frontend\models\PasswordResetRequestForm;
use frontend\models\ResetPasswordForm;
use frontend\models\SignupForm;
use Yii;
use yii\base\InvalidParamException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;

/**
 * Site controller
 */
class SiteController extends Controller {
	/**
	 *
	 * @inheritdoc
	 */
	public $layout = "/webmain";
	public function behaviors() {
		return [ 
			'access' => [ 
				'class' => AccessControl::className (),
				'only' => [ 
					'logout',
					'signup', 'privacidad'
				],
				'rules' => [ 
					[ 
						'actions' => [ 
							'signup', 'privacidad'
						],
						'allow' => true,
						'roles' => [ 
							'?'
						]
					],
					[ 
						'actions' => [ 
							'logout'
						],
						'allow' => true,
						'roles' => [ 
							'@'
						]
					]
				]
			],
			'verbs' => [ 
				'class' => VerbFilter::className (),
				'actions' => [ 
					'logout' => [ 
						'post'
					]
				]
			]
		];
	}

	/**
	 *
	 * @inheritdoc
	 */
	public function actions() {
		return [ 
			'error' => [ 
				'class' => 'yii\web\ErrorAction'
			],
			'captcha' => [ 
				'class' => 'yii\captcha\CaptchaAction',
				'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null
			]
		];
	}
    public function actionPrivacidad(){
       	return $this->render('privacidad');
    }
	/**
	 * Displays homepage.
	 *
	 * @return mixed
	 */
	public function actionIndex() {

		// return $this->render('index');
		$page = $page = \backend\modules\cms\models\Page::getUrlPage ( 'index' );
		return $this->render ( 'page', [
			'page' => $page
		] );
	}
	public function actionPage($url) {
	    //return $url;
		$page = \backend\modules\cms\models\Page::getUrlPage($url);
		$this->layout = "/webmain";
		return $this->render ( 'page', [ 
			'page' => $page
		] );
	}
	public function actionAddcart() {
		$session = Yii::$app->session;
		Yii::$app->controller->enableCsrfValidation = false;
		if (! isset ( $session ["cart"] ))
			$session ["cart"] = [ ];
		$datos = $session ["cart"];
		$producto = $_POST ["producto_id"];
		$cantidad = $_POST ["cantidad"];
		$datos [$producto] = $cantidad;
		$session ["cart"] = $datos;
		return json_encode ( $session ["cart"] );
	}
	public function actionCart() {
		// Yii::$app->session;
		$cart = [ ];
		if (isset ( $_GET ["idpdel"] )) {
			$cart = Yii::$app->session ["cart"];
			unset ( $cart [$_GET ["idpdel"]] );
			Yii::$app->session ["cart"] = $cart;
			return $this->redirect ( [ 
				"cart"
			] );
		}
		if (isset ( $_POST ["idp"] )) {
			$cart = Yii::$app->session ["cart"];
			$cart [$_POST ["idp"]] = $_POST ["cant"];
			Yii::$app->session ["cart"] = $cart;
			return 1;
		}
		if (isset ( Yii::$app->session ["cart"] ))
			$cart = Yii::$app->session ["cart"];
		$producto = new \backend\models\Producto ();
		return $this->render ( "cartlist", [ 
			"cart" => $cart,
			'producto' => $producto
		] );
	}

	/**
	 * Logs in a user.
	 *
	 * @return mixed
	 */
	public function actionLogin() {
		if (! Yii::$app->user->isGuest) {
			return $this->goHome ();
		}

		$model = new LoginForm ();
		if ($model->load ( Yii::$app->request->post () ) && $model->login ()) {

			$user = Yii::$app->user->identity;
			// $url = 'http://172.16.1.8/alcosapi/web/site/login';
			$data = [ 
				'username' => $user->username,
				'codClient' => $user->otros,
				'token' => md5 ( $user->password )
			];
			//print_r($data); exit();
			//$idu = $user->idu;
			\backend\models\ApiRest::sendPost ( 'site/login', $data );

			return $this->redirect ( [ 
				'/account/index'
			] );
			// return $this->goBack();
		} else {
			return $this->render ( 'login', [ 
				'model' => $model
			] );
		}
	}
	
	public function actionActivateKey($token, $a=null) {
		
		if (! Yii::$app->user->isGuest) {
			return $this->redirect(["/site/index"]);
		}
		try {
			$model = new \frontend\models\ActivateUserForm ( $token );
			//print_r($model); exit();
		} catch ( InvalidParamException $e ) {
			throw new BadRequestHttpException ( $e->getMessage () );
		}

		if ($model->load ( Yii::$app->request->post () )) {
			if($model->validate () && $model->ActivateUser ()){
				Yii::$app->session->setFlash ( 'success', 'Su cuenta se ha activado correctamente.' );
				return $this->redirect ([
					"/account/index"
				] );
			}
		}

		return $this->render ( 'activateKey', [ 
			'model' => $model
		] );
	}
	

	/**
	 * Logs out the current user.
	 *
	 * @return mixed
	 */
	public function actionReportes_adversas() {
		$model = new \backend\models\ReportesAdversas ();
		if ($model->load ( Yii::$app->request->post () )) {
			$f1 = new \DateTime ( $model->fecha_reaccion_ad );
			$f2 = new \DateTime ( $model->fecha_ini_tr );
			$f3 = new \DateTime ( $model->fecha_fin_tr );
			$model->fecha_reaccion_ad = $f1->format ( 'Y-m-d' );
			$model->fecha_ini_tr = $f2->format ( 'Y-m-d' );
			$model->fecha_fin_tr = $f3->format ( 'Y-m-d' );
			if ($model->save ()) {
				$para1 = "farmacofigilancia@conectica.bo";
				//$para2 = "slanguidey@grupoalcos.com";
				$titulo = 'FORMULARIO DE REPORTE DE POSIBLES REACCIONES ADVERSAS';
				$cabeceras = 'From: info@conectica.bo' . "\r\n" . 
				// "Reply-To: {$model->email}\r\n".
				"MIME-Version: 1.0\r\n" . "Content-Type: text/html; charset=UTF-8";

				$content = Yii::$app->controller->renderPartial ( 'mail', [ 
					'model' => $model
				] );
				/*mail ( $para1, $titulo, $content, $cabeceras );*/
				//mail ( $para2, $titulo, $content, $cabeceras );
				$emails = ['mardiles@grupoalcos.com', 'orodriguez@grupoalcos.com', 'jloza@grupoalcos.com', 'farmacovigilancia@grupoalcos.com', 'tcondori@grupoalcos.com'];
				Yii::$app->mailer->compose()
				->setTo($emails)
				->setFrom(['ventas@grupoalcos.com' => 'Farmacovigilancia Grupo Alcos S.A.'])
				->setSubject($titulo)
				->setHtmlBody($content)
				->send();
				
				Yii::$app->session->setFlash ( 'contactFormSubmitted' );
				return $this->refresh ();
				\Yii::$app->end ();
			}
			// print_r($model->getErrors());
		}

		return $this->render ( 'reportes_adversas', [ 
			'model' => $model
		] );
	}
	public function actionDetalle($id) {
		$model = \backend\models\Producto::findOne ( $id );
		$listAcdnIds = [ 4,	5, 17, 3, 13, 14, 20 ];
		$idsStrig = implode ( ",", $listAcdnIds );
		$sql = "SELECT * FROM alcos_atributos WHERE id IN (" . $idsStrig . ")";
		$listAcdn = Yii::$app->db->createCommand ( $sql )->queryAll ();
		$sqlN = "SELECT * FROM alcos_atributos WHERE id NOT IN (" . $idsStrig . ")";
		$listAcdnNot = Yii::$app->db->createCommand ( $sqlN )->queryAll ();
		// print_r($listAcdn);
		return $this->renderPartial ( 'detalle_producto', [ 
			'model' => $model,
			'listAcdn' => $listAcdn,
			'listAcdnNot' => $listAcdnNot
		] );
	}
	public function actionLogout() {
		Yii::$app->user->logout ();

		return $this->goHome ();
	}

	/**
	 * Displays contact page.
	 *
	 * @return mixed
	 */
	public function actionContact() {
		$model = new ContactForm ();
		if ($model->load ( Yii::$app->request->post () ) && $model->validate ()) {
			//mardiles@grupoalcos.com  / orodriguez@grupoalcos.com/ jloza@grupoalcos.com
			if ($model->sendEmail ( Yii::$app->params ['adminEmail'] )) {
				Yii::$app->session->setFlash ( 'success', 'Thank you for contacting us. We will respond to you as soon as possible.' );
			} else {
				Yii::$app->session->setFlash ( 'error', 'There was an error sending your message.' );
			}

			return $this->refresh ();
		} else {
			return $this->render ( 'contact', [ 
				'model' => $model
			] );
		}
	}
	public function actionBuscar() {
		$text = $_GET ['term'];
		$bs = "%" . $text . "%";
		// $sql="SELECT idp, referencia, CONCAT(referencia, ', ', nombrepro, ', ', nombresuc, ', ', nombrecat) AS value, subcat_idp, categoria_idp, nombresuc, nombrecat FROM mr_productos LEFT JOIN mr_categoria ON categoria_idp=idc LEFT JOIN mr_items ON subcat_idp=ids WHERE referencia LIKE :busc OR nombrepro LIKE :busc";
		$sql = "SELECT id ids, nombre_sintoma AS value, 'sintomas' as category FROM alcos_sintomas s WHERE s.nombre_sintoma LIKE :text";
		$db = Yii::$app->db->createCommand ( $sql );
		$db->bindParam ( ":text", $bs );
		$sintomas = $db->queryAll (); // 69100347

		/*
		 * $bs=$_GET['term'];
		 * $bs="%".$bs."%";
		 */
		// $sql="SELECT idp, referencia, CONCAT(referencia, ', ', nombrepro, ', ', nombresuc, ', ', nombrecat) AS value, subcat_idp, categoria_idp, nombresuc, nombrecat FROM mr_productos LEFT JOIN mr_categoria ON categoria_idp=idc LEFT JOIN mr_items ON subcat_idp=ids WHERE referencia LIKE :busc OR nombrepro LIKE :busc";
		$ids = null;
		$conditionSimbol = "=";
		if (isset ( $_GET ["idcl"] )) {
			$ids = $_GET ["idcl"];
			$conditionSimbol = "!=";
		}
		if (isset ( $_GET ["idnt"] )) {
			$ids = $_GET ["idnt"];
			$conditionSimbol = "=";
		}
		$sql = "SELECT p.id, p.codigo, p.nombre AS value, p.nombre_web, p.muestra, 'productos' AS category FROM alcos_producto p WHERE publicar=1 AND clase_id" . $conditionSimbol . ":idc AND (codigo LIKE :text OR nombre LIKE :text OR nombre_web LIKE :text)";
		$db = Yii::$app->db->createCommand ( $sql );
		$db->bindParam ( ":text", $bs );
		$db->bindParam ( ":idc", $ids );
		$productos = $db->queryAll ();

		// $sql="SELECT *, GROUP_CONCAT(producto_id) FROM (SELECT * FROM `alcos_tiene` WHERE `descripcion` LIKE :text GROUP BY `producto_id`) AS t GROUP BY descripcion";
		$sql = "SELECT a.titulo AS category, searchString(descripcion, :text) value, GROUP_CONCAT(producto_id) idps FROM alcos_tiene t INNER JOIN alcos_atributos a ON a.id=t.propiedades_id WHERE LOCATE(:text, descripcion)>0 GROUP BY searchString(descripcion, :text)";
		$db = Yii::$app->db->createCommand ( $sql );
		$db->bindParam ( ":text", $text );
		$propiedades = $db->queryAll ();

		$datos = array_merge ( $productos, $sintomas );
		;
		$datos = array_merge ( $datos, $propiedades );
		;
		// $datos["Sintomas"]=$sintomas;

		return json_encode ( $datos, JSON_UNESCAPED_UNICODE );
	}

	/**
	 * Displays about page.
	 *
	 * @return mixed
	 */
	public function actionAbout() {
		return $this->render ( 'about' );
	}
	public function actionAtencion() {
		$model = new ContactForm ();
		$model->subject = 'Atención al cliente Grupo alcos S.A.';
		if ($model->load ( Yii::$app->request->post () ) && $model->validate ()) {
			//mardiles@grupoalcos.com  / orodriguez@grupoalcos.com/ jloza@grupoalcos.com
			$emails = ['mardiles@grupoalcos.com', 'orodriguez@grupoalcos.com', 'jloza@grupoalcos.com', 'tcondori@grupoalcos.com', 'farmacovigilancia@grupoalcos.com'];
			/*Yii::$app->mailer->compose()
			->setTo($emails)
			->setFrom(['ventas@grupoalcos.com' => 'Ventas Grupo Alcos S.A.'])
			->setSubject($titulo)
			->setHtmlBody($content)
			->send();*/
			if ($model->sendEmail ( $emails )) {
				Yii::$app->session->setFlash ( 'success', 'Gracias por contactarnos. Nosotros responderemos a la mayor brevedad posible.' );
			} else {
				Yii::$app->session->setFlash ( 'error', 'Hubo un error al enviar su mensaje.' );
			}
			
			return $this->refresh ();
		} else {
			return $this->render ( 'atencion', [
				'model' => $model
			] );
		}
	}
	public function actionPostulacion() {
		return $this->render ( 'postulacion' );
	}
	public function actionFarmacias($idp = 1, $tipou = null) {
		$lugar = new \backend\models\Lugar ();
		$dep = $lugar->find ()->andFilterWhere ( [ 
			'tipolugar_id' => 2, // tipo departamento
			'lugar_id' => 1 // id Bolivia
		] );
		$depto = $dep->all ();

		$un = new \backend\models\Unidadnegocio ();
		$unneg = $un->find ()->
		// ->select("dmch_lugar.*")
		// ->innerJoin('dmch_lugar', 'alcos_unidadnegocio.lugar_id = dmch_lugar.idl')
		innerJoinWith ( 'lugar' );
		$unidadnegocio = $unneg->where ( 'unidadnegocio_id IS NULL' )->all ();

		$subZonas = $un->find ()->andWhere ( [ 
			'=',
			'unidadnegocio_id',
			$idp
		] )->all ();

		$users = [ ];
		$tipo = 4; // tipo farmacia
		$query = \backend\modules\user\models\Personas::find ()->innerJoin ( 'dmc_user', 'dmc_user.persona_id = dmc_person.idp' )->andWhere ( [ 
			'=',
			'dmc_user.tipo_user',
			$tipo
		] );
		$lugarId = $un;
		$lugarId = $un->findOne ( $idp );
		// $sql="SELECT un.id, un.codigo, un.unidadnegocio, pun.unidad_negocio_id, pun.usuario_id FROM alcos_unidadnegocio un INNER JOIN alcos_pertenece_unegocio pun ON un.id=pun.unidad_negocio_id WHERE lugar_id=7;";
		// $sql="SELECT pun.usuario_id FROM alcos_unidadnegocio un INNER JOIN alcos_pertenece_unegocio pun ON un.id=pun.unidad_negocio_id WHERE lugar_id=:idl";
		if (isset ( $_REQUEST ["idsz"] )) {
			$lugarId = $un->findOne ( $idp );
			$sl = $un->findOne ( $_REQUEST ["idsz"] );
			$lugarId = $un->findOne ( $sl->unidadnegocio_id );
			$idp = $_REQUEST ["idsz"];
			$sql = "SELECT pun.usuario_id FROM alcos_pertenece_unegocio pun WHERE pun.zona_id=:idl" . ($tipou ? " AND subzona_id=:tp" : "") . "";
		} else {
			$sql = "SELECT pun.usuario_id FROM alcos_pertenece_unegocio pun WHERE pun.unidad_negocio_id=:idl" . ($tipou ? " AND subzona_id=:tp" : "") . "";
		}
		$a = Yii::$app->db->createCommand ( $sql );
		/*
		 * if(isset($_REQUEST["tipo"]) && $_REQUEST["tipo"]!=""){
		 * $sql.=" AND subzona_id=:tp";
		 * $a=Yii::$app->db->createCommand($sql);
		 * }
		 */
		if ($tipou)
			$a->bindParam ( ":tp", $tipou );
		$a->bindParam ( ":idl", $idp );
		$users = $a->queryColumn ();
		$query->andWhere ( [ 
			'in',
			'dmc_user.idu',
			$users
		] );
		if ($idp) {
		}
		// add conditions that should always apply here
		$dataProvider = new \yii\data\ActiveDataProvider ( [ 
			'query' => $query,
			'sort' => [ 
				'defaultOrder' => [ 
					'orden' => SORT_ASC
				]
			]
		] );

		// grid filtering conditions
		/*
		 * $query->andFilterWhere([
		 * 'idp' => $this->idp,
		 * 'phone' => $this->phone,
		 * 'birth_date' => $this->birth_date,
		 * 'orden' => $this->orden,
		 * ]);
		 */

		// return $dataProvider;
		return $this->render ( 'farmacias', [ 
			'dataProvider' => $dataProvider,
			'depto' => $depto,
			'lugarId' => $lugarId,
			'unidadnegocio' => $unidadnegocio,
			'subZonas' => $subZonas,
			'tipou' => $tipou
		] );
	}
	public function actionMedicos($idp = null) {
		$es = new \backend\models\Especialidad ();
		$especialidades = $es->find ()
		->alias("es")
		->innerJoin("alcos_pertence_especialidad pes", "pes.especialidad_id=es.id")
		->groupBy(["es.id"])->all ();
		$lugar = new \backend\models\Lugar ();
		$dep = $lugar->find ()->andFilterWhere ( [ 
			'tipolugar_id' => 2,
			'lugar_id' => 1
		] );
		$depto = $dep->all ();

		$un = new \backend\models\Unidadnegocio ();
		$unneg = $un->find ()->where ( 'unidadnegocio_id IS NULL' );
		$unidadnegocio = $unneg->all ();
		unset($unidadnegocio[0]);
		$users = [ ];
		$tipo = 5; // tipo farmacia
		
		$q = \backend\modules\user\models\Personas::find();
		$q->alias("p")
		->innerJoin("alcos_pertence_especialidad pe", "pe.persona_id=p.idp")
		->innerJoin("dmc_user u", "p.idp=u.persona_id")
		->innerJoin("alcos_pertenece_unegocio pun", "pun.usuario_id=u.idu");
		if ($idp) {
			$q->andWhere(["pun.unidad_negocio_id"=>$idp]);
		}
		else
			$q->andWhere(["pun.unidad_negocio_id"=>0]);
		if (isset ( $_GET ["ides"] )) {
			$q->andWhere(["pe.especialidad_id"=>$_GET ["ides"]]);
		}
		// add conditions that should always apply here
		$dataProvider = new \yii\data\ActiveDataProvider ( [ 
			'query' => $q,
			'sort' => [ 
				'defaultOrder' => [ 
					'orden' => SORT_ASC
				]
			]
		] );

		return $this->render ( 'medicos', [ 
			'dataProvider' => $dataProvider,
			'unidadnegocio' => $unidadnegocio,
			'especialidades' => $especialidades
		] );
	}
	public function actionSubzonas() {
		$idz = $_POST ["idz"];
		$un = new \backend\models\Unidadnegocio ();
		$subZonas = $un->find ()->andWhere ( [ 
			'=',
			'unidadnegocio_id',
			$idz
		] )->asArray ()->all ();
		return json_encode ( $subZonas );
	}
	/**
	 * Signs user up.
	 *
	 * @return mixed
	 */
	public function actionSuscribe() {
		$model = new \backend\modules\user\models\Personas ();
		if ($model->load ( Yii::$app->request->post () )) {
			if ($user = $model->save ()) {
				return $this->goHome ();
				/*
				 * if (Yii::$app->getUser()->login($user)){
				 * }
				 */
			}
		}
		return $this->render ( 'suscribe', [ 
			'model' => $model
		] );
	}
	public function actionCreate_account() {
		$model = new \backend\modules\user\models\Personas ();
		$user = new \backend\modules\user\models\User ();
		if ($model->load ( Yii::$app->request->post () ) && $user->load ( Yii::$app->request->post () )) {
			$user->username = $user->username != "" ? $user->username : null;
			$user->status = 1;
			$user->tipo_user = 3;
			$user->persona_id = 1;
			$user->password = $user->contrasena1;
			if ($model->validate () && $user->validate ()) {
				$model->save ();
				$user->persona_id = $model->idp;
				$user->auth_key = Yii::$app->security->generateRandomString ();
				$user->save ();
				if (Yii::$app->getUser ()->login ( $user )) {
					return $this->goHome ();
				}
				return $this->goHome ();
				/*
				 * if (Yii::$app->getUser()->login($user)) {
				 * }
				 */
			}
		}
		// print_r($user->getErrors());

		return $this->render ( 'create_account', [ 
			'model' => $model,
			'user' => $user
		] );
	}
	public function actionSignup() {
		$model = new SignupForm ();
		if ($model->load ( Yii::$app->request->post () )) {
			if ($user = $model->signup ()) {
				if (Yii::$app->getUser ()->login ( $user )) {
					return $this->goHome ();
				}
			}
		}

		return $this->render ( 'signup', [ 
			'model' => $model
		] );
	}
	
	public function actionRegistrate() {
		$this->layout = "/webmain";
		$model = new \backend\modules\user\models\Personas ();
		$user = new \backend\modules\user\models\User ();
		if ($model->load ( Yii::$app->request->post () ) && $user->load ( Yii::$app->request->post () )) {
			$user->status = 1;
			$user->tipo_user = 3;
			// $user->persona_id=1;
			$user->password = $user->contrasena1;
			if ($model->validate () && $user->validate ()) {
				$model->save ();
				$user->persona_id = $model->idp;
				$user->auth_key = Yii::$app->security->generateRandomString ();
				$user->save ();
				$login = new LoginForm ();
				$login->username = $model->email;
				$login->password = $user->password;
				if ($login->login ()) {
					return $this->goHome ();
				} else {
					print_r ( $login->getErrors () );
					Yii::$app->end ();
				}
				return $this->goHome ();
			}
		}
		// print_r($user->getErrors());
		
		return $this->render ( 'registrate', [
				'model' => $model,
				'user' => $user
		] );
	}

	/**
	 * Requests password reset.
	 *
	 * @return mixed
	 */
	public function actionRequestPasswordReset() {
		$model = new PasswordResetRequestForm ();
		if ($model->load ( Yii::$app->request->post () ) && $model->validate ()) {
			
			if ($model->sendEmail ()) {
				Yii::$app->session->setFlash ( 'success', 'Revise su correo electrónico para obtener más instrucciones.' );

				return $this->redirect(['/account/index']);
			} else {
				//print "________";
				Yii::$app->session->setFlash ( 'error', 'Lo sentimos, no podemos restablecer la contraseña de la dirección de correo electrónico proporcionada.' );
			}
		}
		
		//print_r($model->getErrors());

		return $this->render ( 'requestPasswordResetToken', [ 
			'model' => $model
		] );
	}

	/**
	 * Resets password.
	 *
	 * @param string $token
	 * @return mixed
	 * @throws BadRequestHttpException
	 */
	public function actionResetPassword($token) {
		try {
			$model = new ResetPasswordForm ( $token );
		} catch ( InvalidParamException $e ) {
			throw new BadRequestHttpException ( $e->getMessage () );
		}

		if ($model->load ( Yii::$app->request->post () ) && $model->validate () && $model->resetPassword ()) {
			Yii::$app->session->setFlash ( 'success', 'Nueva contraseña guardado.' );

			return $this->redirect ( [ 
				"/account/index"
			] );
		}

		return $this->render ( 'resetPassword', [ 
			'model' => $model
		] );
	}
}