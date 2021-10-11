<?php

namespace app\modules\user\controllers;

use backend\modules\user\models\User;
use backend\modules\user\models\UsuarioSearch;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use backend\modules\user\models\Personas;

/**
 * UsuarioController implements the CRUD actions for User model.
 */
class UsuarioController extends Controller
{
    /**
     *
     * @inheritdoc
     */
    // public $layout = '@backend/modules/user/views/layouts/main';
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => [
                        'POST'
                    ]
                ]
            ],
            'access' => [
                'class' => \yii\filters\AccessControl::className(),
                // 'only' => ['index', 'create'],
                'rules' => [
                    /*
                     * [
                     * 'allow' => true, //todos los usuarios
                     * 'actions' => ['create', 'error'],
                     * ],
                     */
                    [
                        'allow' => true,
                        // 'actions' => ['index', 'create', 'update', 'view', 'delete', 'deletegroup', 'order', 'excel'],
                        'roles' => [
                            '@'
                        ],
                        'matchCallback' => function ($rule, $action) {
                            return \backend\modules\user\models\Typeuser::getAccessPermission($this->module->id, $this->id, $action->id);
                        }
                    ]
                ]
            ]
        ];
    }

    /**
     * Lists all User models.
     *
     * @return mixed
     */
    public function actionIndex()
    {
        $un = \backend\models\Unidadnegocio::getUNList();
        $unOptionList = \yii\helpers\ArrayHelper::map($un, "id", "unidadnegocio");

        $searchModel = new UsuarioSearch ();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'unOptionList' => $unOptionList
        ]);
    }

    public function actionGenerarclave($file = null)
    {
        $un = \backend\models\Unidadnegocio::getUNList();
        $unOptionList = \yii\helpers\ArrayHelper::map($un, "id", "unidadnegocio");

        $searchModel = new UsuarioSearch ();
        $searchModel->status = 0;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, 0);
        $userFront = [3, 4, 5];
        $dataProvider->query->andWhere(["in", "tipo_user", $userFront]);
        $dataProvider->query->andWhere(["password" => null]);

        return $this->render('generarclave', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'unOptionList' => $unOptionList
        ]);
    }

    /**
     * Displays a single User model.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionMe()
    {
        $id = Yii::$app->user->identity->id;
        $model = $this->findModel($id);
        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     *
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new User ();
        $person = new Personas();
        $person->scenario = 'register';
        $model->scenario = 'register';
        $model->tipo_user = 1;
        $model->status = 2;

        if ($person->load(Yii::$app->request->post())) {
            $person->email = $person->email ? $person->email : null;
            //$attribs = ( object ) Yii::$app->request->post ( 'Personas' );
            $person->medio = 3;
            if ($person->validate())
                $model->persona_id = 1;
            //print_r($person->getErrors()); exit();
        }
        if ($model->load(Yii::$app->request->post())) {
            $model->generatePasswordResetToken();
            //print_r($_POST["unnegList"]); exit();
            $model->unidadnegocio = isset($_POST["unnegList"]) ? count($_POST["unnegList"]) : 0;
            //print_r($model->getErrors());
            //exit();

            $model->persona_id = 1;
            if ($person->validate() && $model->validate()) {
                //$codUser = $model->generateRandomString ( 6 );
                $clave = $model->generateRandomString(5);
                $model->auth_key = $clave;
                //$model->otros = $codUser;
                $person->save();
                $model->persona_id = $person->idp;
                $model->save();
                if (isset($_POST["unnegList"])) {
                    $sql = "INSERT INTO alcos_pertenece_unegocio(usuario_id, unidad_negocio_id, sendMail) VALUES (:idu, :idun, :sendMail)";
                    $ins = Yii::$app->db->createCommand($sql);
                    $unnegList = $_POST["unnegList"];
                    foreach ($unnegList as $idun) {
                        $idu = $model->idu;
                        $ins->bindParam(":idu", $idu);
                        $ins->bindParam(":idun", $idun);
                        $ins->bindParam(":sendMail", $model->sendMail);
                        $ins->execute();
                    }
                }
                $data = Yii::$app->urlManagerBackend->createAbsoluteUrl(['site/register', 'token' => $model->password_reset_token]);
                $html = '';
                $name = $person->first_name ? $person->first_name : $person->razon_social;
                $html .= '<!DOCTYPE html>
					<html>
					<head>
						<title>Ejemplos Javascript</title>
						<link rel="stylesheet" type="text/css" href="css/estilo.css">
					</head>
					<body>';
                $html .= '<center><img src="' . Yii::$app->urlManagerFrontend->createAbsoluteUrl('/') . "images/alcos.png" . '" width="100"></center>
					<h1>Activar cuenta</h1>
					<h3>Hola ' . $name . '.</h3>
					<p>Para activar tu cuenta ingresa <a href="' . $data . '" width="150"><b>aquí.</b></a><br><br>O copia y pega este enlace en tu navegador <a href="' . $data . '" width="150"><b>' . $data . '</b></a></p><br/>Un saludo,<br/><br/>El equipo de Grupo Aclos';
                $html .= '</body>
					</html>';
                Yii::$app->mailer->compose()
                    ->setTo($person->email)
                    ->setFrom(['ventas@grupoalcos.com' => 'Grupo Alcos S.A.'])
                    ->setSubject('Activar cuenta')
                    ->setHtmlBody($html)
                    ->send();

                /*$content = $this->renderPartial( 'activateUser', [
                    'model' => $model
                ] );
                $filePdf = 'media/active_user/Usuario.pdf';
                $mpdf = new \Mpdf\Mpdf ([
                    'margin_top' => 35,
                    'margin_bottom' => 25,
                ]);
                //$mpdf->SetHeader ( 'Dmc|Alcos|{PAGENO}' );
                $mpdf->SetHeader ( '<img src="' . Yii::$app->urlManagerFrontend->BaseUrl . '/images/alcos.png" width="90"/>||{PAGENO}' );
                $mpdf->SetFooter ( 'Conectica' );
                $mpdf->WriteHTML ( $content );
                $mpdf->title = 'Alcos - ' . $model->persona->first_name;
                $mpdf->subject = 'PDF Document Subject';
                $mpdf->keywords = 'David, Yii2, export, vista, pdf';
                $mpdf->forcePortraitHeaders = true;
                $mpdf->defaultheaderfontsize = 10;
                $mpdf->defaultheaderfontstyle = 'B';
                $mpdf->defaultheaderline = 0;
                $mpdf->defaultfooterfontsize = 10;
                $mpdf->defaultfooterfontstyle = 'BI';
                $mpdf->defaultfooterline = 0;
                $mpdf->Output ($filePdf, 'F');
                Yii::$app->session->setFlash ( 'filePdf', $filePdf );*/

                return $this->redirect(['index']);
            }
            //print_r($person->getErrors());
            //print_r($model->getErrors()); exit();
        }
        // print_r($model->getErrors());
        return $this->render('create', [
            'model' => $model,
            'person' => $person
        ]);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     *
     * @param integer $id
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $profileId = $model->tipo_user;
        $listInUNeg = Yii::$app->db->createCommand("SELECT pun.unidad_negocio_id, sendMail FROM alcos_pertenece_unegocio pun WHERE pun.usuario_id=:idu", [":idu" => $model->idu])->queryAll();
        $listInUN = array_column($listInUNeg, 'unidad_negocio_id');

        $persona = new \backend\modules\user\models\Personas ();
        if ($persona->findOne($model->persona_id) !== null) {
            $persona = $persona->findOne($model->persona_id);
            $persona->scenario = 'updateuser';
        }
        // $personUser=true;
        if ($persona->load(Yii::$app->request->post())) {
            //print_r(Yii::$app->request->post ('Personas'));
            //$persona->attributes = Yii::$app->request->post ('Personas');
            $persona->email = $persona->email ? $persona->email : null;
            /*$attribs = ( object ) Yii::$app->request->post ( 'Personas' );
            $persona->first_name = $attribs->first_name;
            $persona->last_name = $attribs->last_name;
            $persona->email = $attribs->email?$attribs->email:null;
            $persona->phone = $attribs->phone;
            $persona->address = $attribs->address;*/
            $persona->medio = 3;
            $persona->doc_id = $persona->doc_id ? $persona->doc_id : null;
            //print $persona->first_name." * ";
            if ($persona->save())
                $model->persona_id = $persona->idp;
            /*print $model->persona_id."  - ".$persona->first_name;
        print_r($persona->getErrors()); exit();*/
        }
        $filex = date('U');
        if ($model->load(Yii::$app->request->post())) {
            //print $model->status; exit();
            //$model->tipo_user = 1;
            $model->scenario = 'updateuser';

            if (isset($_POST["resetDataAccess"])) {
                $filePdf = Yii::$app->urlManagerBackend->baseUrl . '/media/active_user/Usuario-' . $model->idu . '-' . $filex . '.pdf';
                // print '<a href="'.$filePdf.'">Pdf</a>'; exit();
                if (is_file($filePdf))
                    unlink($filePdf);
                $model->status = 2;
                $model->generatePasswordResetToken();
                //$model->scenario = 'loadusers';
                $model->auth_key = $model->generateRandomString(5);
            }
            $model->unidadnegocio = 1;
            if (isset($_POST["unnegList"]))
                $model->unidadnegocio = count($_POST["unnegList"]);
            if ($model->save()) {
                if (isset($_POST["resetDataAccess"])) {
                    //$model->generatePasswordResetToken();
                    $userFront = [3, 4, 5];
                    $data = $data = Yii::$app->urlManagerBackend->createAbsoluteUrl(['site/register', 'token' => $model->password_reset_token]);
                    if (in_array($model->tipo_user, $userFront)) {
                        $act = 'site/activate-key';
                        if ($model->username && $model->password)
                            $act = 'site/reset-password';
                        $data = Yii::$app->urlManagerFrontend->createAbsoluteUrl([$act, 'token' => $model->password_reset_token]);
                        //$resetLink = Yii::$app->urlManager->createAbsoluteUrl(['site/reset-password', 'token' => $user->password_reset_token]);
                        $content = $this->renderPartial('activateUser', [
                            'model' => $model,
                            'dataLink' => $data
                        ]);
                        $filePdf = 'media/active_user/Usuario-' . $model->idu . '-' . $filex . '.pdf';
                        $mpdf = new \Mpdf\Mpdf ([
                            'margin_top' => 35,
                            'margin_bottom' => 25,
                        ]);
                        //$mpdf->SetHeader ( 'Dmc|Alcos|{PAGENO}' );
                        //$mpdf->SetHeader ( '<img src="' . Yii::$app->urlManagerFrontend->BaseUrl . '/images/alcos.png" width="90"/>||{PAGENO}' );
                        $mpdf->SetFooter('GRUPO ALCOS S.A.');
                        $mpdf->WriteHTML($content);
                        $mpdf->title = 'Alcos - ' . $model->persona->first_name;
                        $mpdf->subject = 'PDF Document Subject';
                        $mpdf->keywords = 'David, Yii2, export, vista, pdf';
                        $mpdf->forcePortraitHeaders = true;
                        $mpdf->defaultheaderfontsize = 10;
                        $mpdf->defaultheaderfontstyle = 'B';
                        $mpdf->defaultheaderline = 0;
                        $mpdf->defaultfooterfontsize = 10;
                        $mpdf->defaultfooterfontstyle = 'BI';
                        $mpdf->defaultfooterline = 0;
                        $mpdf->Output($filePdf, 'F');
                        Yii::$app->session->setFlash('filePdf', $filePdf);
                    }
                    $name = $persona->first_name ? $persona->first_name : $persona->razon_social;
                    $html = '';
                    $html .= '<!DOCTYPE html>
					<html>
					<head>
						<title>Ejemplos Javascript</title>
						<link rel="stylesheet" type="text/css" href="css/estilo.css">
					</head>
					<body>';
                    $html .= '<center><img src="' . Yii::$app->urlManagerFrontend->createAbsoluteUrl('/') . "images/alcos.png" . '" width="100"></center>
					<h1>Activar cuenta</h1>
					<h3>Hola ' . $name . '.</h3>
					<p>Para activar tu cuenta ingresa <a href="' . $data . '" width="150"><b>aquí.</b></a><br><br>O copia y pega este enlace en tu navegador <a href="' . $data . '" width="150"><b>' . $data . '</b></a></p><br/>Un saludo,<br/><br/>El equipo de Grupo Alcos S.A.';
                    $html .= '</body>
					</html>';
                    Yii::$app->mailer->compose()
                        ->setTo($persona->email)
                        ->setFrom(['ventas@grupoalcos.com' => 'Grupo Alcos S.A.'])
                        ->setSubject('Activar cuenta')
                        ->setHtmlBody($html)
                        ->send();
                }

                if (isset($_POST["unnegList"])) {
                    $sqlup = "UPDATE alcos_pertenece_unegocio SET sendMail=:sendMail WHERE usuario_id=:idu AND unidad_negocio_id=:idun";
                    $upd = Yii::$app->db->createCommand($sqlup);
                    $sql = "INSERT INTO alcos_pertenece_unegocio(usuario_id, unidad_negocio_id, sendMail) VALUES (:idu, :idun, :sendMail)";
                    $ins = Yii::$app->db->createCommand($sql);
                    $unnegList = $_POST["unnegList"];
                    $isSend = $model->sendMail ? 1 : 0;
                    foreach ($unnegList as $idun) {
                        $idu = $model->idu;
                        if (in_array($idun, $listInUN)) {
                            //unset($listInUN[$idun]);
                            $listInUN = array_diff($listInUN, [$idun]);
                            $upd->bindParam(":idu", $idu);
                            $upd->bindParam(":idun", $idun);
                            $upd->bindParam(":sendMail", $isSend);
                            $upd->execute();
                        } else {
                            $ins->bindParam(":idu", $idu);
                            $ins->bindParam(":idun", $idun);
                            $ins->bindParam(":sendMail", $isSend);
                            $ins->execute();
                        }
                    }
                    //print_r($listInUN); exit();
                    if (count($listInUN) > 0) {
                        $listId = implode(", ", $listInUN);
                        $sql = "DELETE FROM alcos_pertenece_unegocio WHERE usuario_id = :idu AND unidad_negocio_id IN (" . $listId . ")";
                        Yii::$app->db->createCommand($sql, [":idu" => $model->idu])->execute();
                    }
                }
                return $this->redirect([
                    'index'
                ]);
            }

        }
        //print_r($model->getErrors()); exit();
        return $this->render('update', [
            'model' => $model,
            'persona' => $persona,
            'listInUN' => $listInUN,
            'listInUNeg' => $listInUNeg
        ]);
    }

    public function actionActivate()
    {
        $model = new User;
        $filePdf = null;
        if (isset($_POST["dataKeys"])) {
            $dataKeys = explode(",", $_POST["dataKeys"]);
            /*$sql = "UPDATE dmc_user SET password_reset_token=:clave, status=2 WHERE idu=:idu";
            $upd = Yii::$app->db->createCommand ( $sql );*/
            foreach ($dataKeys as $idu) {
                $user = $model->findOne($idu);
                $clave = $model->generateRandomString(5);
                if (!\backend\modules\user\models\User::isPasswordResetTokenValid($user->password_reset_token)) {
                    $user->generatePasswordResetToken();
                    $user->status = 2;
                    $user->auth_key = $clave;
                    $user->password = null;
                    //$user->contrasena1=$user->password;
                    //$user->contrasena2=$user->password;
                    if (!$user->save()) {
                        //print_r($user->getErrors()); exit();
                        //return false;
                    }
                    //$user->auth_key = $clave."*";
                    //print_r($user->getErrors());
                }
            }
            //print_r($dataKeys); exit();
            $content = $this->renderPartial('printpdf', [
                'dataKeys' => $dataKeys
            ]);
            $filePdf = 'media/active_user/Activacion-Usuarios.pdf';
            $mpdf = new \Mpdf\Mpdf ([
                'margin_top' => 35,
                'margin_bottom' => 25,
            ]);
            //$mpdf->SetHeader ( 'Dmc|Alcos|{PAGENO}' );
            //$mpdf->SetHeader ( '<img src="' . Yii::$app->urlManagerFrontend->BaseUrl . '/images/alcos.png" width="90"/>||{PAGENO}' );
            //$mpdf->SetFooter ( 'GRUPO ALCOS S.A.' );
            $mpdf->WriteHTML($content);
            $mpdf->title = 'Alcos - ' . $model->persona->first_name;
            $mpdf->subject = 'PDF Document Subject';
            $mpdf->keywords = 'David, Yii2, export, vista, pdf';
            $mpdf->forcePortraitHeaders = true;
            $mpdf->defaultheaderfontsize = 10;
            $mpdf->defaultheaderfontstyle = 'B';
            $mpdf->defaultheaderline = 0;
            $mpdf->defaultfooterfontsize = 10;
            $mpdf->defaultfooterfontstyle = 'BI';
            $mpdf->defaultfooterline = 0;
            $mpdf->margin_header = 20;
            $mpdf->Output($filePdf, 'F');
            Yii::$app->session->setFlash('filePdf', $filePdf);
        }
        return $this->redirect(["generarclave"]);
    }

    public function actionChangepwd()
    {
        $id = Yii::$app->user->identity->id;
        $model = \backend\modules\user\models\User::findOne($id);
        if ($model->load(Yii::$app->request->post())) {
            //
            $model->scenario = "resetPassword";
            //$user->setPassword($this->password);
            $password = $model->contrasena1;
            $salt = substr(base64_encode(openssl_random_pseudo_bytes('30')), 0, 22);
            $salt = strtr($salt, array(
                '+' => '.'
            ));
            $hash = crypt($password, '$2y$10$' . $salt);
            $model->removePasswordResetToken();
            $model->password = $hash;
            //print $salt." +++ ".$model->auth_key." ";
            $model->beforePassword = crypt($model->beforePassword, '$2y$10$' . $model->auth_key);
            $model->auth_key = $salt;
            //$user->username = $this->username;
            //$user->contrasena1 = $this->password;
            //$user->contrasena2 = $this->password;
            $model->status = 1;
            //Yii::$app->session->setFlash ( 'success', 'Nueva contraseña guardado.' );
            if ($model->save()) {
                return $this->redirect([
                    "me"
                ]);
            }

        }

        $model->beforePassword = '';

        return $this->render('changepwd', [
            'model' => $model
        ]);
    }

    public function actionChange()
    {
        $id = Yii::$app->user->identity->persona_id;
        $model = \backend\modules\user\models\Personas::findOne($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['me']);
        }

        return $this->render('../personas/update', [
            'model' => $model,
        ]);
    }

    public function actionPrintpdf($id)
    {
        $model = $this->findModel($id);
        $content = $this->renderPartial('printpdf', [
            'model' => $model
        ]);
        $mpdf = new \Mpdf\Mpdf ();
        $mpdf->SetHeader('Dmc|Alcos|{PAGENO}');
        $mpdf->SetFooter('Conectica');
        $mpdf->WriteHTML($content);
        $mpdf->title = 'Alcos ' . $model->persona->first_name;
        $mpdf->subject = 'PDF Document Subject';
        $mpdf->keywords = 'David, Yii2, export, vista, pdf';
        $mpdf->forcePortraitHeaders = true;
        $mpdf->defaultheaderfontsize = 10;
        $mpdf->defaultheaderfontstyle = 'B';
        $mpdf->defaultheaderline = 0;
        $mpdf->defaultfooterfontsize = 10;
        $mpdf->defaultfooterfontstyle = 'BI';
        $mpdf->defaultfooterline = 0;
        $mpdf->Output();
        exit ();
    }


    public function actionLoadpersonal()
    {
        if (!isset(Yii::$app->session ["dataClients"])) {
            $token = md5(Yii::$app->user->identity->password);
            $response = \backend\models\ApiRest::sendPost('service/personal', $token);
            if (isset($response["response"]) && is_array($response["response"])) {
                $data = $response["response"];
                Yii::$app->session ["dataClients"] = $data;
                return $this->redirect(["loadclients"]);
                exit();
            }
        }
        if (isset($_POST["update"]) && isset(Yii::$app->session ["dataClients"])) {
            $data = Yii::$app->session ["dataClients"];
            $listCodCli = array_column($data, "codigo_cliente");
            $listIdsText = implode(", ", $listCodCli);
            $sqlUpdate = "UPDATE dmc_user SET status=0 WHERE tipo_user = 4 AND otros NOT IN (" . $listIdsText . ")";
            Yii::$app->db->createCommand($sqlUpdate)->execute();
            $sqlImp = "SELECT importUser(:tipoUser, :codcli, :name, :address, :phone1, :phone2, :medio, :un, :nit) AS importUser;";
            $db = Yii::$app->db;
            $importUser = $db->createCommand($sqlImp);
            $tipoUser = 14;
            $medio = 3;
            foreach ($data as $model) {
                $phone = ( string )$model ['telefono'];
                $num = explode("-", $phone);
                $phone1 = null;
                $phone2 = null;
                if (count($num) > 1) {
                    if (strlen($num[0]) > 6 && strlen($num[1]) > 1) {
                        $phone1 = (int)$num[0];
                        $phone2 = (int)$num[1];
                    } else {
                        $phone1 = $num[0] . $num[1];
                    }
                } else {
                    $phone1 = $num[0] != "" ? $num[0] : null;
                }
                $phone1 = (int)$phone1;
                $codcli = trim($model ['codigo_cliente']);
                $name = trim($model ['nombre']);
                $address = trim($model ['direccion']);
                $un = (int)trim($model ['unidad_negocio']);
                $nit = intval(trim($model ['nit']));
                $nit = $nit == 0 ? null : $nit;
                $importUser->bindValue(":tipoUser", $tipoUser);
                $importUser->bindValue(":codcli", $codcli);
                $importUser->bindValue(":name", $name);
                $importUser->bindValue(":address", $address);
                $importUser->bindValue(":phone1", $phone1);
                $importUser->bindValue(":phone2", $phone2);
                $importUser->bindValue(":un", $un);
                $importUser->bindValue(":medio", $medio);
                $importUser->bindValue(":nit", $nit);
                $importUser->queryScalar();
            }
            unset(Yii::$app->session ["dataClients"]);
            return $this->redirect(["index"]);
        }
        return $this->render("loadclients");
        exit();
    }

    public function actionLoadclients()
    {
        //$time_in = $this->microtime_float ();
        /*if(isset(Yii::$app->session ["dataClients"])){
            unset(Yii::$app->session ["dataClients"]);
            print "Ya existe<br/>";
            if(isset(Yii::$app->session ["dataClients"]))
                print " Aun existe";
            else
                print " Se borró";
        }
        else{
            print "No existe";
        }
        exit();*/
        if (!isset(Yii::$app->session ["dataClients"])) {
            $token = md5(Yii::$app->user->identity->password);
            $response = \backend\models\ApiRest::sendPost('service/listclient', $token);
            //exit();
            if (isset($response["response"]) && is_array($response["response"])) {
                $data = $response["response"];
                Yii::$app->session ["dataClients"] = $data;
                /*$sql = "SELECT u.idu, u.username, u.otros, u.status, u.password_reset_token FROM dmc_user u WHERE tipo_user=4 AND otros IS NOT null";
                $listClientsWeb = Yii::$app->db->createcommand ( $sql )->queryAll ();
                Yii::$app->session ["listClientsWeb"] = $listClientsWeb;*/

                return $this->redirect(["loadclients"]);
                exit();
            }
        }
        if (isset($_POST["update"]) && isset(Yii::$app->session ["dataClients"])) {
            //ini_set('max_execution_time', 0);
            $data = Yii::$app->session ["dataClients"];
            $listCodCli = array_column($data, "codigo_cliente");
            $listIdsText = implode(", ", $listCodCli);
            $sqlUpdate = "UPDATE dmc_user SET status=0 WHERE tipo_user = 4 AND otros NOT IN (" . $listIdsText . ")";
            //$sqlUpdate = "CALL reset_user_farms(".$listIdsText.", 4)";
            Yii::$app->db->createCommand($sqlUpdate)->execute();

            $sqlImp = "SELECT importUser(:tipoUser, :codcli, :name, :address, :phone1, :phone2, :medio, :un, :nit) AS importUser;";

            $db = Yii::$app->db;
            $importUser = $db->createCommand($sqlImp);
            $tipoUser = 4; //farmacia
            $medio = 3;
            foreach ($data as $model) {
                $phone = ( string )$model ['telefono'];
                $num = explode("-", $phone);

                $phone1 = null;
                $phone2 = null;
                if (count($num) > 1) {
                    if (strlen($num[0]) > 6 && strlen($num[1]) > 1) {
                        $phone1 = (int)$num[0];
                        $phone2 = (int)$num[1];
                    } else {
                        $phone1 = $num[0] . $num[1];
                    }
                } else {
                    $phone1 = $num[0] != "" ? $num[0] : null;
                }
                $phone1 = (int)$phone1;

                $codcli = trim($model ['codigo_cliente']);
                $name = trim($model ['nombre']);
                $address = trim($model ['direccion']);
                $un = (int)trim($model ['unidad_negocio']);
                $nit = intval(trim($model ['nit']));
                $nit = $nit == 0 ? null : $nit;

                $importUser->bindValue(":tipoUser", $tipoUser);
                $importUser->bindValue(":codcli", $codcli);
                $importUser->bindValue(":name", $name);
                $importUser->bindValue(":address", $address);
                $importUser->bindValue(":phone1", $phone1);
                $importUser->bindValue(":phone2", $phone2);
                $importUser->bindValue(":un", $un);
                $importUser->bindValue(":medio", $medio);
                $importUser->bindValue(":nit", $nit);
                $importUser->queryScalar();
            }
            //exit();
            unset(Yii::$app->session ["dataClients"]);
            //print "T: ".$count;
            return $this->redirect(["index"]);
        }
        return $this->render("loadclients");
        //$time_out = $this->microtime_float ();
        //echo " Tiempo empleado: " . ($time_out - $time_in);
        exit();

        /*Yii::$app->session ["listInsertWeb"] = $listNoWeb;
        Yii::$app->session ["listNoSai"] = $listNoSai;*/
    }







    public function actionLoadmedicos()
    {
        //$time_in = $this->microtime_float ();
        /*if(isset(Yii::$app->session ["dataMedicos"])){
         unset(Yii::$app->session ["dataMedicos"]);
         print "Ya existe<br/>";
         if(isset(Yii::$app->session ["dataMedicos"]))
         print " Aun existe";
         else
         print " Se borró";
         }
         else{
         print "No existe";
         }
         exit();*/
        if (!isset(Yii::$app->session ["dataMedicos"])) {
            $token = md5(Yii::$app->user->identity->password);
            $response = \backend\models\ApiRest::sendPost('service/listmedicos', $token);

            if (isset($response["response"]) && is_array($response["response"])) {
                $data = $response["response"];
                Yii::$app->session ["dataMedicos"] = $data;
                /*$sql = "SELECT u.idu, u.username, u.otros, u.status, u.password_reset_token FROM dmc_user u WHERE tipo_user=4 AND otros IS NOT null";
                 $listClientsWeb = Yii::$app->db->createcommand ( $sql )->queryAll ();
                 Yii::$app->session ["listClientsWeb"] = $listClientsWeb;*/

                return $this->redirect(["loadmedicos"]);
                exit();
            }
        }
        if (isset($_POST["update"]) && isset(Yii::$app->session ["dataMedicos"])) {
            //ini_set('max_execution_time', 0);
            $data = Yii::$app->session ["dataMedicos"];
            $listCodCli = array_column($data, "codigo_cliente");
            $listIdsText = implode(", ", $listCodCli);
            $sqlUpdate = "UPDATE dmc_user SET status=0 WHERE tipo_user = 5 AND otros NOT IN (" . $listIdsText . ")";
            //$sqlUpdate = "CALL reset_user_farms(".$listIdsText.", 4)";
            Yii::$app->db->createCommand($sqlUpdate)->execute();

            $sqlImp = "SELECT importUser(:tipoUser, :codcli, :name, :address, :phone1, :phone2, :medio, :un, :nit) AS `importUser`;";

            $db = Yii::$app->db;
            $importUser = $db->createCommand($sqlImp);
            $tipoUser = 5; //farmacia
            $medio = 3;

            $sqlEs = "SELECT findEspPern(:esId, :userId) AS ides";
            $ins1 = Yii::$app->db->createCommand($sqlEs);

            /*$unset = "DELETE FROM alcos_pertence_especialidad WHERE 1;
           ALTER TABLE alcos_pertence_especialidad AUTO_INCREMENT = 1;";*/
            $delInList = [];
            foreach ($data as $model) {
                $phone1 = ( string )$model ['telefono'];
                $phone2 = ( string )$model ['phone'];
                /*$num = explode("-", $phone);

                $phone1 = null;
                $phone2 = null;
                if(count($num)>1){
                    if(strlen($num[0])>6 && strlen($num[1])>1){
                        $phone1 = (int) $num[0];
                        $phone2 = (int) $num[1];
                    }
                    else{ $phone1 = $num[0].$num[1]; }
                }
                else{ $phone1 = $num[0]!=""?$num[0]:null; }
                $phone1 = (int) $phone1;*/

                $codcli = trim($model ['codigo_cliente']);
                $name = trim($model ['nombre']);
                $address = trim($model ['direccion']);
                $un = (int)trim($model ['unidad_negocio']);
                $nit = intval(trim($model ['nit']));
                $nit = $nit == 0 ? null : $nit;

                $importUser->bindValue(":tipoUser", $tipoUser);
                $importUser->bindValue(":codcli", $codcli);
                $importUser->bindValue(":name", $name);
                $importUser->bindValue(":address", $address);
                $importUser->bindValue(":phone1", $phone1);
                $importUser->bindValue(":phone2", $phone2);
                $importUser->bindValue(":un", $un);
                $importUser->bindValue(":medio", $medio);
                $importUser->bindValue(":nit", $nit);
                //print $importUser->getRawSql(); exit();
                $userId = $importUser->queryScalar();

                $med = trim($model["medialcos"]);
                if ($med == "SI") {
                    $esId = trim($model["idrubro"]);
                    $ins1->bindParam(":esId", $esId);
                    $ins1->bindParam(":userId", $userId);
                    $ins1->queryScalar();
                } else {
                    array_push($delInList, $userId);
                }

                //$importUser->debugDumpParams();
            }
            $idus = '0';
            if (count($delInList) > 0)
                $idus = implode(", ", $delInList);
            $sql1 = "SELECT `persona_id` FROM `dmc_user` WHERE `idu` IN (" . $idus . ")";
            $iduList = Yii::$app->db->createCommand($sql1)->queryColumn();
            $idps = 0;
            if ($iduList) {
                $idps = implode(", ", $iduList);
            }
            $sql2 = "DELETE FROM alcos_pertence_especialidad WHERE persona_id IN ({$idps})";
            Yii::$app->db->createCommand($sql2)->execute();
            //exit();
            unset(Yii::$app->session ["dataMedicos"]);
            //print "T: ".$count;
            return $this->redirect(["index"]);
        }
        return $this->render("loadmedicos");
        exit();
    }

    /*
     public function actionLoadclients() {
        $time_in = $this->microtime_float ();

        // $data = ['codes'=>$jsonText]; //service/listclient
        $token = md5 ( Yii::$app->user->identity->password );
        $response = \backend\models\ApiRest::sendPost ( 'service/listclient', $token );
        if(isset($response["response"]) && is_array($response["response"])){
            $data = $response["response"];
            $listCodCli = array_column($data, "codigo_cliente");

            $listIdsText = implode(", ", $listCodCli);
        }
        print_r($listIdsText); exit();


        $result = file_get_contents ( $urlWS, false, $context );

        $clientsCodeSai = [ ];
        $listClientsSai = [ ];
        if ($result === FALSE) {
        } else {
            $data = json_decode ( $result, true );
            $listClientsSai = $data;
        }

        $sql = "SELECT u.idu, u.username, u.tipo_user, u.otros, p.first_name, p.phone, p.address, u.status FROM dmc_user u INNER JOIN dmc_person p ON p.idp=u.persona_id WHERE tipo_user=4 AND otros IS NOT null";
        $listClientsWeb = Yii::$app->db->createcommand ( $sql )->queryAll ();

        $codClientsSai = array_column ( $listClientsSai, 'codigo_cliente' );
        $codClientsWeb = array_column ( $listClientsWeb, 'otros' );

        $listNoWeb = [ ];
        foreach ( $listClientsSai as $key => $model ) {
            if (! in_array ( $model ['codigo_cliente'], $codClientsWeb )) {
                // array_push($listNoWeb, $model);
                $listNoWeb [$model ['codigo_cliente']] = $model;
            }
        }
        $listNoSai = [ ];
        foreach ( $listClientsWeb as $j => $user ) {
            if (! in_array ( $user ['otros'], $codClientsSai )) {
                // array_push($listNoSai, $user);
                $listNoSai [$user ['otros']] = $user;
            }
        }

        Yii::$app->session ["listInsertWeb"] = $listNoWeb;
        Yii::$app->session ["listNoSai"] = $listNoSai;

        return $this->render ( "loadclients", [
                "listNoWeb" => $listNoWeb,
                'listNoSai' => $listNoSai,
                'time_in' => $time_in,
                'ctl' => $this
        ] );
    }
     * */

    /*
     * public function actionInsertnewclients() {
     * if (! isset ( Yii::$app->session ["codeInserts"] ))
     * Yii::$app->session ["codeInserts"] = [ ];
     * $newClients = Yii::$app->session ["listClients"];
     * $listNoInsert = Yii::$app->session ["codeInserts"];
     * $sqlu = "SELECT otros FROM dmc_user WHERE tipo_user = 4 AND otros IS NOT NULL";
     * $listIdUsr = Yii::$app->db->createCommand ( $sqlu )->queryColumn ();
     * $totalReg = 0;
     * $insertSql = [ ];
     * $sqltxt = "";
     * // print count($newClients); print '+++++++++++++++++++++++++++++++'; exit();
     *
     * $sqlf = "SELECT id, codigo FROM alcos_unidadnegocio WHERE codigo = :un";
     * $q = Yii::$app->db->createCommand ( $sqlf );
     * foreach ( $newClients as $key => $row ) {
     * $v = ( object ) $row;
     * if (! in_array ( $v->codigo_cliente, $listIdUsr )) {
     * $totalReg ++;
     * $nombre = ( string ) $v->nombre;
     * $nombre = str_replace ( "'", "\'", $v->nombre );
     * $direccion = ( string ) $v->direccion;
     * $direccion = str_replace ( "'", "\'", $v->direccion );
     * $phone = ( integer ) $v->telefono;
     * // $sql="SET @idp=insertPerson('".$nombre."', '".$direccion."', '".$phone."'); INSERT INTO dmc_user(tipo_user, persona_id, otros, status) VALUES (4, @idp, '".$v->codigo_cliente."', 0);";
     * $sql = "SET @idp=insertPerson('" . $nombre . "', '" . $direccion . "', '" . $phone . "'); SET @idu = insertUser(4, @idp, '" . $v->codigo_cliente . "', '".date('Y-m-d H:i:s')."');";
     *
     * $q->bindParam ( ":un", $v->unidad_negocio );
     * $un = $q->queryOne ();
     *
     * $sql .= "INSERT INTO alcos_pertenece_unegocio(usuario_id, unidad_negocio_id) VALUES (@idu, '" . $un ['id'] . "');";
     * // print $sql;exit ();
     *
     * $sqltxt .= $sql;
     * if ($totalReg % 300 == 0) {
     * $insertSql [] = $sqltxt;
     * $sqltxt = "";
     * }
     * }
     * }
     * if (strlen ( $sqltxt ) > 0) {
     * $insertSql [] = $sqltxt;
     * $sqltxt = "";
     * }
     * $key = 0;
     * foreach ( $insertSql as $key => $val ) {
     * $s = Yii::$app->db->createCommand ( $val )->execute ();
     * }
     * Yii::$app->session ["listClients"] = null;
     * Yii::$app->session ["codeInserts"] = null;
     * return $key;
     * }
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect([
            'index'
        ]);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     *
     * @param integer $id
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException (Yii::t('app', 'The requested page does not exist.'));
    }
}
