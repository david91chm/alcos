<?php
namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use common\models\LoginForm;


/*********/
use backend\models\Upload;
/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * @inheritdoc
     */
	 public $enableCsrfValidation = false;
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['login', 'error','upload','marca','noti', 'register'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index', 'soap', 'loadusers', 'loadclients', 'loaddata', 'pdf','marca', 'loader', 'query'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }
	


    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }
	
    public function actionUpload() {
		$secret = uniqid()."_".date('U');
		$fileName = 'file';
        $uploadPath = Yii::getAlias('@webroot') . '/upload/';
        if (isset($_FILES[$fileName])) {
            $file = \yii\web\UploadedFile::getInstanceByName($fileName);
            if ($file->saveAs($uploadPath . $secret . $file->name)) {
                echo \yii\helpers\Json::encode($secret.$file);
				$img = $secret . $file->name;
				$model = new Upload();
				$model->xs($img);
				$model->sm($img);
				$model->md($img);
				$model->lg($img);
				$model->xlg($img);
				exit();
            }
        }
        return false;
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex(){
    	//print $this->module->id;
        return $this->render('index');
    }
	
    public function actionRegister($token=null) {
    	//unset(Yii::$app->session["dataClients"]);
    	try {
    		//$model = new \frontend\models\ActivateUserForm ( $token );
    		if (empty($token) || !is_string($token)) {
    			throw new \yii\base\InvalidParamException('Password reset token cannot be blank.');
    		}
    	} catch ( \yii\base\InvalidParamException $e ) {
    		throw new \yii\web\BadRequestHttpException ( $e->getMessage () );
    	}
    	
    	$user = \backend\modules\user\models\User::findByAcivateToken($token);
    	if (!$user) {
    		throw new \yii\web\NotFoundHttpException('Error en la activación de usuario.');
    	}
    	//print_r($user); exit();
    	//print_r(Yii::$app->request->post ()); exit();
    	$model = $user;
    	if ($model->load ( Yii::$app->request->post () )) {
    		//
    		$user->scenario="resetPassword";
    		//$user->setPassword($this->password);
    		$password = $model->contrasena1;
    		$salt = substr ( base64_encode ( openssl_random_pseudo_bytes ( '30' ) ), 0, 22 );
    		$salt = strtr ( $salt, array (
    				'+' => '.'
    		) );
    		$hash = crypt ( $password, '$2y$10$' . $salt );
    		$user->removePasswordResetToken();
    		$model->password = $hash;
    		$model->auth_key = $salt;
    		//$user->username = $this->username;
    		//$user->contrasena1 = $this->password;
    		//$user->contrasena2 = $this->password;
    		$user->status = 1;
    		//Yii::$app->session->setFlash ( 'success', 'Nueva contraseña guardado.' );
    		if($user->save()){
    			return $this->redirect ( [
    				"login"
    			] );
    		}
    		
    	}
    	
    	//$model = new \backend\modules\user\models\User();
    	
    	/*$model->scenario = 'register';
    	$model->status = 1;
    	if ($model->load ( Yii::$app->request->post () )) {
    		$password = $model->contrasena1;
    		$salt = substr ( base64_encode ( openssl_random_pseudo_bytes ( '30' ) ), 0, 22 );
    		$salt = strtr ( $salt, array (
    				'+' => '.'
    		) );
    		$hash = crypt ( $password, '$2y$10$' . $salt );
    		$model->password = $hash;
    		$model->auth_key = $salt;
    		
    		if ($model->save ()) {
    			return $this->redirect ( [
    					'index'
    			] );
    		}
    		// print_r($model->getErrors());
    	}*/
    	
    	return $this->renderPartial( 'register', [
    			'model' => $model
    	] );
    }
    
    /**
     * Login action.
     *
     * @return string
     */
    public function actionLogin()
    {
		//print md5('$2y$10$X9bZMinGZLW8YKJ1JofVIOs6F24lWbq4mT8BDNfDUyxVKW9w9.dJm');
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
			
        	$user = Yii::$app->user->identity;
        	// $url = 'http://172.16.1.8/alcosapi/web/site/login';
        	$data = [
        			'username' => $user->username,
        			'codClient' => $user->otros,
        			'token' => md5 ( $user->password )
        	];
        	$idu = $user->idu;
        	//print_r($data); exit();
        	\backend\models\ApiRest::sendPost ( 'site/login', $data );
			
			//print "[".Yii::$app->user->identity->id."]"; exit();
			
            return $this->goBack();
        } else {
            return $this->renderPartial('login', [
                'model' => $model,
            ]);
        }
    }

    /**
     * Logout action.
     *
     * @return string
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
}
